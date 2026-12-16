<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class TBankService{
    protected string $terminal;
    protected string $secret;
    protected string $url;
    
    //
    public function __construct(){
        $this->terminal = config('services.tbank.terminal');
        $this->secret = config('services.tbank.secret');
        $this->url = rtrim(config('services.tbank.url'), '/') . '/';
    }

    public function initPayment(array $paymentData): array
    {
        // Обязательно добавляем TerminalKey во все запросы
        $paymentData['TerminalKey'] = $this->terminal;

        // Автоматически генерируем Token безопасности
        $paymentData['Token'] = $this->generateToken($paymentData);

        // Отправляем POST-запрос (Laravel сам конвертирует массив в JSON)
        $response = Http::withHeaders([
            'Accept' => 'application/json',
        ])->post($this->url . 'Init', $paymentData);

        if ($response->successful() && $response->json('Success') === true) {
            return [
                'success'     => true,
                'payment_id'  => $response->json('PaymentId'),
                'payment_url' => $response->json('PaymentURL'),
            ];
        }

        return [
            'success' => false,
            'message' => $response->json('Message') ?? 'Не удалось создать платеж в банке',
        ];
    }

    public function generateToken(array $params): string
    {
        // Исключаем массивы и объекты (DATA, Receipt, Shops), а также сам старый Token
        unset($params['Token'], $params['DATA'], $params['Receipt'], $params['Shops']);

        // Добавляем секретный пароль терминала для подписи
        $params['Password'] = $this->secret;

        // Сортируем ключи по алфавиту
        ksort($params);

        // Склеиваем все значения в одну строку
        $string = '';
        foreach ($params as $value) {
            if (is_scalar($value)) {
                $string .= $value;
            }
        }

        // Хешируем в SHA-256
        return $string ;// hash('sha256', $string);
    }
}