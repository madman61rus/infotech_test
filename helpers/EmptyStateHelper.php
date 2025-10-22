<?php

namespace app\helpers;

use yii\helpers\Html;

/**
 * Helper for generating empty state messages
 */
class EmptyStateHelper
{
    /**
     * Generate empty state message for books
     * @return string
     */
    public static function books()
    {
        return '<div class="text-center py-5">
            <i class="fas fa-book fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">Книги не найдены</h4>
            <p class="text-muted">Попробуйте изменить параметры поиска или добавьте новую книгу</p>
        </div>';
    }

    /**
     * Generate empty state message for authors
     * @return string
     */
    public static function authors()
    {
        return '<div class="text-center py-5">
            <i class="fas fa-user fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">Авторы не найдены</h4>
            <p class="text-muted">Попробуйте изменить параметры поиска или добавьте нового автора</p>
        </div>';
    }

    /**
     * Generate empty state message for users
     * @return string
     */
    public static function users()
    {
        return '<div class="text-center py-5">
            <i class="fas fa-users fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">Пользователи не найдены</h4>
            <p class="text-muted">Попробуйте изменить параметры поиска</p>
        </div>';
    }

    /**
     * Generate generic empty state message
     * @param string $title
     * @param string $description
     * @param string $icon
     * @return string
     */
    public static function generic($title, $description = '', $icon = 'fas fa-inbox')
    {
        $html = '<div class="text-center py-5">
            <i class="' . $icon . ' fa-3x text-muted mb-3"></i>
            <h4 class="text-muted">' . Html::encode($title) . '</h4>';
        
        if ($description) {
            $html .= '<p class="text-muted">' . Html::encode($description) . '</p>';
        }
        
        $html .= '</div>';
        
        return $html;
    }
}
