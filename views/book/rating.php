<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $topAuthors app\models\Author[] */
/* @var $selectedYear string */

$this->title = 'Рейтинг авторов';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="book-rating">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <!-- Выбор года -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-calendar"></i> Выберите год
                    </h5>
                    <form method="get" action="<?= Url::to(['rating']) ?>">
                        <div class="input-group">
                            <select name="year" class="form-select" onchange="this.form.submit()">
                                <?php for ($y = date('Y'); $y >= 1900; $y--): ?>
                                    <option value="<?= $y ?>" <?= $selectedYear == $y ? 'selected' : '' ?>>
                                        <?= $y ?> год
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <!-- Скрытое поле для сохранения других параметров -->
                        <?php foreach (Yii::$app->request->queryParams as $key => $value): ?>
                            <?php if ($key !== 'year'): ?>
                                <input type="hidden" name="<?= Html::encode($key) ?>" value="<?= Html::encode($value) ?>">
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="bi bi-info-circle"></i> Информация
                    </h5>
                    <p class="mb-0">Топ 10 авторов по количеству выпущенных книг в <?= $selectedYear ?> году</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Рейтинг авторов -->
    <?php if (!empty($topAuthors)): ?>
        <div class="row">
            <?php foreach ($topAuthors as $index => $author): ?>
                <div class="col-lg-6 col-xl-4 mb-4">
                    <div class="card h-100 rating-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="position-badge me-3">
                                    <span class="badge bg-primary rounded-circle position-number">
                                        <?= $index + 1 ?>
                                    </span>
                                </div>
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-1"><?= Html::encode($author->getFullName()) ?></h5>
                                    <p class="text-muted mb-0">Автор</p>
                                </div>
                            </div>
                            
                            <div class="stats-row mb-3">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="stat-item">
                                            <div class="stat-number text-primary">
                                                <i class="bi bi-book"></i> <?= $author->book_count ?>
                                            </div>
                                            <div class="stat-label">Книг в <?= $selectedYear ?></div>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="stat-item">
                                            <div class="stat-number text-success">
                                                <i class="bi bi-trophy"></i> #<?= $index + 1 ?>
                                            </div>
                                            <div class="stat-label">Место в рейтинге</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid">
                                <?= Html::a('<i class="bi bi-eye"></i> Посмотреть книги', ['catalog', 'AuthorSearch[fullName]' => $author->getFullName()], [
                                    'class' => 'btn btn-outline-primary btn-sm'
                                ]) ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                        <h4 class="mt-3">Нет данных</h4>
                        <p class="text-muted">В <?= $selectedYear ?> году не было выпущено ни одной книги</p>
                        <?= Html::a('Посмотреть каталог', ['catalog'], ['class' => 'btn btn-primary']) ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.rating-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.rating-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.position-number {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    font-weight: bold;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: bold;
    margin-bottom: 0.25rem;
}

.stat-label {
    font-size: 0.875rem;
    color: #6c757d;
}

.rating-card .card-title {
    color: #212529;
    font-weight: 600;
}

.rating-card .text-muted {
    color: #6c757d !important;
}

/* Специальные цвета для топ-3 */
.rating-card:nth-child(1) .position-number {
    background: linear-gradient(45deg, #ffd700, #ffed4e) !important;
    color: #000 !important;
}

.rating-card:nth-child(2) .position-number {
    background: linear-gradient(45deg, #c0c0c0, #e8e8e8) !important;
    color: #000 !important;
}

.rating-card:nth-child(3) .position-number {
    background: linear-gradient(45deg, #cd7f32, #daa520) !important;
    color: #fff !important;
}
</style>

<script>
// Плавная смена года без полной перезагрузки
document.addEventListener('DOMContentLoaded', function() {
    const yearSelect = document.querySelector('select[name="year"]');
    if (yearSelect) {
        yearSelect.addEventListener('change', function() {
            // Показываем индикатор загрузки
            const form = this.closest('form');
            const submitBtn = document.createElement('button');
            submitBtn.type = 'submit';
            submitBtn.style.display = 'none';
            form.appendChild(submitBtn);
            
            // Добавляем класс загрузки к форме
            form.classList.add('loading');
            
            // Отправляем форму
            submitBtn.click();
        });
    }
});
</script>
