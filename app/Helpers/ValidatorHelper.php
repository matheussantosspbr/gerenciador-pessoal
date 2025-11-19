
<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ValidCpfOrCnpj implements Rule
{
    public function passes($attribute, $value)
    {
        // Excluir caracteres não numéricos
        $value = preg_replace('/\D/', '', $value);

        if (strlen($value) == 11) {
            return $this->validateCpf($value);
        } elseif (strlen($value) == 14) {
            return $this->validateCnpj($value);
        }

        return false;
    }

    public function validateCpf($cpf)
    {
        if (strlen($cpf) != 11) {
            return false;
        }

        $cpf = array_map('intval', str_split($cpf));
        for ($i = 9; $i < 11; $i++) {
            for ($j = 0, $k = 0; $k < $i; $k++) {
                $j += $cpf[$k] * (($i + 1) - $k);
            }

            $j = ((10 * $j) % 11) % 10;
            if ($cpf[$k] != $j) {
                return false;
            }
        }

        return true;
    }

    public function validateCnpj($cnpj)
    {
        if (strlen($cnpj) != 14) {
            return false;
        }

        $cnpj = array_map('intval', str_split($cnpj));
        $sum1 = 0;
        $sum2 = 0;
        $multipliers1 = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $multipliers2 = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

        for ($i = 0; $i < 12; $i++) {
            $sum1 += $cnpj[$i] * $multipliers1[$i];
            $sum2 += $cnpj[$i] * $multipliers2[$i];
        }

        $sum1 = (($sum1 % 11) < 2) ? 0 : 11 - ($sum1 % 11);
        if ($cnpj[12] != $sum1) {
            return false;
        }

        $sum2 += $sum1 * $multipliers2[12];
        $sum2 = (($sum2 % 11) < 2) ? 0 : 11 - ($sum2 % 11);

        return ($cnpj[13] == $sum2);
    }

    public function message()
    {
        return 'O CNPJ fornecido não é um CNPJ válido.';
    }
}