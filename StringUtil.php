<?php

class StringUtil
{
    public function maiuscula($texto)
    {
        return strtoupper($texto);
    }

    public function minuscula($texto)
    {
        return strtolower($texto);
    }

    public function tamanho($texto)
    {
        return strlen($texto);
    }
}
