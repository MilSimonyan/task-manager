<?php

namespace App\Response;

class PaginatedResponse
{
    public static function format($pagination): array
    {
        return [
            'data' => $pagination->getItems(),
            'meta' => [
                'page' => $pagination->getCurrentPageNumber(),
                'per_page' => $pagination->getItemNumberPerPage(),
                'total' => $pagination->getTotalItemCount(),
                'pages' => ceil($pagination->getTotalItemCount() / $pagination->getItemNumberPerPage())
            ]
        ];
    }
}
