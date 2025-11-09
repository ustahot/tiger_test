<?php
declare(strict_types=1);

namespace Models;

/**
 * Абстрактная модель с набором артифактов, присущих всем моделям
 */
abstract class ModelAbstract
{
    public ?int $id; //id объекта модели

}