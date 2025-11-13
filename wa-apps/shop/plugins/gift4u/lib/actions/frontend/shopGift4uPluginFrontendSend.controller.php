<?php

class shopGift4uPluginFrontendSendController extends waJsonController
{
    public function execute()
    {
        $email = waRequest::post('email', '', waRequest::TYPE_STRING_TRIM);
        $product_id = waRequest::post('product_id', 0, waRequest::TYPE_INT);

        if (!waString::isEmail($email)) {
            $this->errors[] = 'Укажите корректный email.';
            return;
        }

        if (!$product_id) {
            $this->errors[] = 'Не определён товар подарка.';
            return;
        }

        try {
            /** @var shopGift4uPlugin $plugin */
            $plugin = wa()->getPlugin('gift4u');
            $set_id = $plugin->getGiftSetId();

            if ($set_id === '') {
                $this->errors[] = 'Плагин не настроен: укажите ID списка товаров в настройках.';
                return;
            }

            $product_ids = $plugin->getProductIdsFromSet($set_id);
            if (!$product_ids || !in_array($product_id, $product_ids)) {
                $this->errors[] = 'Указанный товар не участвует в акции.';
                return;
            }

            $product_model = new shopProductModel();
            $product = $product_model->getById($product_id);

            if (!$product) {
                $this->errors[] = 'Не удалось загрузить данные товара.';
                return;
            }

            $product_data = $plugin->buildProductPayload($product);

            $mail = new waMailMessage('Ваш подарок!', $this->buildEmailBody($product_data));
            $mail->setTo($email);

            if (!$mail->send()) {
                $this->errors[] = 'Не удалось отправить письмо. Попробуйте позже.';
                return;
            }

            $this->response = array(
                'message' => 'Письмо с подарком отправлено на ' . $email . '.',
                'product' => $product_data,
            );
        } catch (Exception $e) {
            $this->errors[] = 'Внутренняя ошибка: ' . $e->getMessage();
        }
    }

    protected function buildEmailBody(array $product)
    {
        $lines = array(
            'Здравствуйте!',
            '',
            'Ваш подарок — товар: "' . $product['name'] . '"',
            'Цена: ' . $product['price'],
            'Ссылка: ' . $product['url'],
            '',
            'Спасибо, что участвуете в акции!',
        );

        return implode("\n", $lines);
    }
}
