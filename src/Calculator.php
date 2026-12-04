<?php

class Calculator
{
    public function calculate(
        float $first,
        string $operator,
        float $second
    ): float {

        switch ($operator) {

            case '+':
                return $first + $second;

            case '-':
                return $first - $second;

            case '*':
                return $first * $second;

            case '/':
                if ($second == 0) {
                    throw new InvalidArgumentException(
                        "Division par zéro impossible."
                    );
                }

                return $first / $second;

            default:
                throw new InvalidArgumentException(
                    "Opérateur non autorisé."
                );
        }
    }
}