<?php
declare(strict_types=1);

// Name: Aurelia Kumadey
// Student ID: 22438158
// Question 3: Polymorphism

enum Network: string{
    case MTN = "MTN";
    case Telecel = "Telecel";
    case AirtelTigo = "AirtelTigo";
}

interface PaymentMethod{
    public function getName(): string;
    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod{
    public function __construct(private Network $network, private string $phone) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone number must contain exactly 10 digits and start with 0.");
        }
    }

    public function getName(): string{
        return $this->network->value . " Mobile Money (" . $this->phone . ")";
    }

    public function getFee(float $amount): float{
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod{
    public function __construct(private string $cardNumber) {}

    public function getName(): string{
        return "Card Payment (****" . substr($this->cardNumber, -4) . ")";
    }

    public function getFee(float $amount): float{
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod{
    public function getName(): string{
        return "Cash Payment";
    }

    public function getFee(float $amount): float{
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod{
    public function __construct(private string $bankName){}

    public function getName(): string{
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float{
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return  "Amount: GHS " . $amount. " Payment Method: " . $method->getName() . " Fee: GHS " . $fee . " Total: GHS " . $total;
}