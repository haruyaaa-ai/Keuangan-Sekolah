<?php

namespace App\Observers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityObserver
{
    protected function makeEntry($model, $action)
    {
        $user = Auth::user();
        ActivityLog::create([
            'user_id' => $user?->id,
            'activity' => $action,
            'description' => json_encode(['model'=>get_class($model),'attributes'=>$model->getAttributes()]),
            'ip_address' => request()?->ip(),
            'user_agent' => request()?->header('User-Agent'),
        ]);
    }

    public function created($model)
    {
        $this->makeEntry($model,'created');
    }

    public function updated($model)
    {
        $this->makeEntry($model,'updated');
    }

    public function deleted($model)
    {
        $this->makeEntry($model,'deleted');
    }
}
