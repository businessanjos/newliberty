<?php

namespace App\Services\MCP;

use App\Services\OpenAI\RunService;
use Illuminate\Support\Facades\Log;

class MCPClient
{
    public function processRunActions($required_actions, $threadId, $runid, $contact)
    {
        try {
            $companyId = $contact->company_id;
            $responses = [];
            foreach ($required_actions as $action) {
                $function = str_replace('_', '\\', $action['function']['name']);
                $function = str_replace('-', '::', $function);
                $arguments = json_decode($action['function']['arguments'], true);
                $arguments['contact_id'] = $contact->id;
                $output = call_user_func($function, $arguments);
                $responses[] = ['tool_call_id' => $action["id"], "output" => $output];
            }
            $tools["tool_outputs"] = $responses;

            (new RunService)->sendToolResponse(
                $tools, $threadId, $runid);
        } catch (\Throwable $th) {
            Log::channel('mcp')->warning('Houve um erro ao executar as funções da company '. $companyId . ' -> ' . $th->getMessage());
            throw $th;
        }
    }

    public function getTools()
    {
        return config('openai.tools');
    }
}
