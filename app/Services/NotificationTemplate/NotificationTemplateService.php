<?php

namespace App\Services\NotificationTemplate;

use App\Models\NotificationTemplate;
use App\Models\TemplatesMeta;
use Exception;

class NotificationTemplateService 
{
    public function saveConfig($templateId, $days, $timeInput)
    {
        // Verifica se o template existe
        $templateMeta = TemplatesMeta::find($templateId);
        if (!$templateMeta) {
            throw new Exception('Template inválido.');
        }

        // Quebra o horário HH:MM em horas e minutos
        [$hours, $minutes] = explode(':', $timeInput);

        // Converte para total de minutos
        $totalMinutes = ($days * 1440) + ((int) $hours * 60) + (int) $minutes;

        // Cria o registro de notificação
        $notificationTemplate = new NotificationTemplate();
        $notificationTemplate->template_meta_id = $templateMeta->id;
        $notificationTemplate->time = $totalMinutes;
        $notificationTemplate->save();

        return $notificationTemplate;
    }

    public function updateConfig($notificationTemplateId, $templateId, $days, $timeInput)
    {
        // Verifica se o template de notificação existe
        $notificationTemplate = NotificationTemplate::find($notificationTemplateId);
        if (!$notificationTemplate) {
            throw new Exception('Template de notificação não encontrado.');
        }

        // Verifica se o templateMeta ainda existe
        $templateMeta = TemplatesMeta::find($templateId);
        if (!$templateMeta) {
            throw new Exception('Template inválido.');
        }

        // Quebra o horário HH:MM em horas e minutos
        [$hours, $minutes] = explode(':', $timeInput);

        // Converte para total de minutos
        $totalMinutes = ($days * 1440) + ((int) $hours * 60) + (int) $minutes;

        // Atualiza o template de notificação
        $notificationTemplate->template_meta_id = $templateMeta->id;
        $notificationTemplate->time = $totalMinutes;
        $notificationTemplate->save();

        return $notificationTemplate;
    }
}