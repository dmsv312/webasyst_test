<?php

class shopGift4uPluginFrontendSpinController extends waJsonController
{
    public function execute()
    {
        try {
            /** @var shopGift4uPlugin $plugin */
            $plugin = wa()->getPlugin('gift4u');
            $set_id = $plugin->getGiftSetId();

            if ($set_id === '') {
                $this->errors[] = 'Плагин не настроен: укажите ID списка товаров в настройках.';
                return;
            }

            $product_ids = $plugin->getProductIdsFromSet($set_id);

            if (!$product_ids) {
                $this->errors[] = 'В указанном списке нет товаров.';
                return;
            }

            $product_id = $product_ids[array_rand($product_ids)];

            $product_model = new shopProductModel();
            $product = $product_model->getById($product_id);

            if (!$product) {
                $this->errors[] = 'Не удалось загрузить данные товара.';
                return;
            }

            $product_data = $plugin->buildProductPayload($product);

            $this->response = array(
                'product' => $product_data,
            );
        } catch (Exception $e) {
            $this->errors[] = 'Внутренняя ошибка: ' . $e->getMessage();
        }
    }
}
