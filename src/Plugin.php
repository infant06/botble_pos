<?php

namespace Adrient\Pos;

use Botble\PluginManagement\Abstracts\PluginOperationAbstract;
use Botble\Setting\Models\Setting;
use Illuminate\Support\Facades\Schema;

class Plugin extends PluginOperationAbstract
{
    public static function remove(): void
    {
        Schema::dropIfExists('pos_orders');
        Schema::dropIfExists('pos_order_items');
        Schema::dropIfExists('pos_sessions');

        Setting::query()
            ->where('key', 'like', 'pos_%')
            ->delete();
    }
}
