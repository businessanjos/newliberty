<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\Meta\TemplateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;
use Str;

class FacebookController extends Controller
{
    public $url = 'https://graph.facebook.com/v23.0/';

    public function fetchFacebook(Request $request)
    {
        $code = $request->input('code');

        $response = Http::timeout(30)->get($this->mountUrl('oauth/access_token'), [
            'client_id' => env('FACEBOOK_CLIENT_ID'),
            'client_secret' => env('FACEBOOK_CLIENT_SECRET'),
            'code' => $code,
        ]);

        if ($response->failed()) {
            return response()->json(['error' => 'Erro ao se conectar com o facebook. Tente novamente.'], 400);
        }

        try {
            DB::beginTransaction();

            $accessToken = $response->json()['access_token'];
            Log::channel('meta-client')->warning('TOKEN: ' . $accessToken);
            $company = Company::find(session('company_id'));
            $company->setConfig('meta_access_token', $accessToken);
            // Busca o WABA (whatsapp business account) com base no token autenticado
            $waba = Http::withToken(env('FACEBOOK_ADMIN_TOKEN'))->timeout(30)->get($this->mountUrl('debug_token'), [
                'input_token' => $accessToken,
            ])->json();
            Log::warning($waba);
            // Dentro de granular scopes, temos dois WABAs, sendo o primeiro do usuário e o segundo do app
            foreach ($waba['data']['granular_scopes'] as $value) {
                if (isset($value['target_ids'])) {
                    $wabaId = $value['target_ids'][0];
                    break;
                }
            }
            $company->setConfig('whatsapp_business_account_id', $wabaId);

            // Busca o telefone do WABA
            $phone = Http::withToken($accessToken)->timeout(30)->get($this->mountUrl("$wabaId/phone_numbers"))->json();
            Log::warning($phone);

            if ($response->failed()) {
                return response()->json(['error' => 'Erro ao registrar o aplicativo no facebook. Tente novamente.'], 400);
            }
            if (count($phone['data']) > 0) {
                $phoneId = reset($phone['data'])['id'];
            }
            $company->setConfig('whatsapp_phone_number_id', $phoneId);
            $company->setConfig('whatsapp_settings_done', 'yes');

            $company->save();
            DB::commit();

            try {
                $result = (new TemplateService)->sendMetaFixTemplate($company);

                if($result && isset($result->meta_status)) {
                    if($result->meta_status === 'REJECTED') {
                        Log::warning('Template rejeitado pela meta');
                        $result->delete();

                        (new TemplateService)->sendMetaFixTemplate($company);
                    }
                }

                if($result && isset($result->meta_category) && $result->meta_category !== "UTILITY"){

                    Log::warning('Template não é da categoria UTILITY');
                    $result->delete();

                    (new TemplateService)->sendMetaFixTemplate($company);
                }

                return response()->json(['success' => 'Autenticado com sucesso.']);
            }catch(\Throwable $th) {
                Log::error("Erro ao enviar template para a Meta: " . $th->getMessage());
            }
            return response()->json(['success' => 'Autenticado com sucesso.']);

        } catch (\Throwable $th) {
            DB::rollback();
            Log::warning($th);

            return response()->json(['error' => 'Erro ao se conectar com o facebook. Tente novamente.'], 400);
        }
    }

    public function getPhoneData()
    {
        $company = Auth::user()->company;
        $response = Http::withToken($company->getconfig('meta_access_token'))->timeout(30)->get($this->mountUrl("{$company->getConfig('whatsapp_phone_number_id')}"))->json();

        return $response;
    }

    public function revoke()
    {
        $user = Auth::user();
        $accessToken = $user->company->getConfig('meta_access_token');

        if ($accessToken) {
            $response = Http::delete("https://graph.facebook.com/me/permissions", [
                'access_token' => $accessToken,
            ]);

            if (!$response->successful()) {
                return response()->json(['error' => 'Falha ao revogar permissão no Facebook'], 500);
            }
        }

        $company = $user->company;
        $company->setConfig('meta_access_token', null);
        $company->setConfig('whatsapp_phone_number_id', null);
        $company->setConfig('whatsapp_business_account_id', null);
        $company->setConfig('whatsapp_settings_done', "no");

        return response()->json(['message' => 'Conta desconectada com sucesso']);
    }

    private function mountUrl($target)
    {
        return Str::of($this->url)
            ->finish('/')
            ->append($target);
    }
}
