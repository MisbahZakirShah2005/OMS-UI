<?php

function extractShopifyNextPageInfo(): ?string
{
    $headers = headers_list();

    foreach ($headers as $header) {

        if (stripos($header, 'link:') !== false) {

            if (preg_match('/page_info=([^&>]+)/', $header, $matches)) {
                return $matches[1];
            }

        }

    }

    return null;
}