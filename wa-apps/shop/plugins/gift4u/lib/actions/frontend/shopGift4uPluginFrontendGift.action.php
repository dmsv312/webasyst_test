<?php

class shopGift4uPluginFrontendGiftAction extends waViewAction
{
    public function execute()
    {
        /** @var shopGift4uPlugin $plugin */
        $plugin = wa()->getPlugin('gift4u');

        $gift_set_id = $plugin->getGiftSetId();

        $base_url = wa()->getRouteUrl('shop/frontend/gift');
        $base_url = rtrim($base_url, '/');

        $this->view->assign(array(
            'gift_set_id' => $gift_set_id,
            'spin_url'    => $base_url . '/spin/',
            'send_url'    => $base_url . '/send/',
        ));
    }
}
