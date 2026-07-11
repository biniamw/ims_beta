<?php

namespace App\Traits;

use App\Events\RealTimeUpdate;
use Illuminate\Support\Facades\Log;

trait BroadcastsUpdates
{
    /**
     * Broadcast a real-time update
     *
     * @param mixed $model The model being updated
     * @param string $action The action (created, updated, deleted)
     * @param string $modelType The model type name (e.g., 'payment-order')
     */
    protected function broadcastUpdate($model, string $action, string $modelType)
    {
        try {
            $channel = "{$modelType}-updates";
            $eventName = str_replace('-', '.', $modelType) . ".{$action}";
            $data = [
                'action' => $action,
                'model' => $model->toArray(),
                'model_type' => $modelType,
                'model_class' => get_class($model),
                'socket_id' => request()->header('X-Socket-ID'),
                'timestamp' => now()->toDateTimeString(),
                'user' => auth()->user() ? auth()->user()->only('id', 'name', 'email') : null
            ];
            event(new RealTimeUpdate($data, $channel, $eventName));
            Log::info("Real-time update broadcasted", [
                'channel' => $channel,
                'event' => $eventName,
                'model_type' => $modelType,
                'model_id' => $model->id,
                'action' => $action,
                'socket_id' => request()->header('X-Socket-ID'),
                'user_id' => auth()->id()
            ]);
        } catch (\Exception $e) {
            Log::error("Failed to broadcast real-time update", [
                'error' => $e->getMessage(),
                'model_type' => $modelType,
                'model_id' => $model->id ?? null,
                'action' => $action,
                'channel' => $channel ?? 'unknown',
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
