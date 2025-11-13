<?php

class shopGift4uPlugin extends shopPlugin
{
    public function getGiftSetId()
    {
        return trim($this->getSettings('gift_set_id'));
    }

    public function buildProductPayload(array $product)
    {
        $product_url = shopHelper::getProductUrl($product, true);

        $image_url = '';
        if (!empty($product['image_id'])) {
            $image_model = new shopProductImagesModel();
            $image = $image_model->getById($product['image_id']);
            if ($image) {
                $image_url = shopImage::getUrl($image, $product['id'], '200x0');
            }
        }

        if (!$image_url) {
            $image_url = wa()->getRootUrl(true) . 'wa-apps/shop/plugins/gift4u/img/placeholder.png';
        }

        $price_formatted = waCurrency::format('%{h}', $product['price'], $product['currency']);

        return array(
            'id'               => $product['id'],
            'name'             => $product['name'],
            'price'            => $price_formatted,
            'price_formatted'  => $price_formatted,
            'url'              => $product_url,
            'image_url'        => $image_url,
        );
    }

    public function getProductIdsFromSet($set_id)
    {
        $collection = new shopProductsCollection('set/' . (int) $set_id);
        $products = $collection->getProducts('id');

        if (!$products) {
            return array();
        }

        return array_keys($products);
    }
}
