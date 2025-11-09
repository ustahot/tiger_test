<?php

namespace Requests;

class GetPostsByFilterRequest implements RequestInterface
{

    private array $validated;

    /**
     * @throws \Exception
     */
    public function __construct(readonly private array $request)
    {
        $this->validate();
    }

    /**
     * Валидация
     *
     * @throws \Exception
     */
    private function validate(): void
    {
        $this->validated = [];

        // Категория
        if (isset($this->request['category'])) {
            $this->validated['category'] = $this->request['category'];
        }

        // Дата
        if (isset($this->request['date'])) {

            $dateItems = explode('-', $this->request['date']);

            if (!isset($dateItems[2]) || isset($dateItems[3])) {
                throw new \Exception('Неверный формат даты');
            }

            if (!checkdate(year: $dateItems[2], month: $dateItems[1], day: $dateItems[0])) {
                throw new \Exception('Неверный формат даты');
            }

            $this->validated['date'] = $dateItems[2] . '-' . $dateItems[1] . '-' . $dateItems[0];
        }

        if (count($this->validated) === 0) {
            throw new \Exception('Не указано условие фильра');
        }
    }

    /**
     * @return array
     */
    public function getValidated(): array
    {
        return $this->validated;
    }
}