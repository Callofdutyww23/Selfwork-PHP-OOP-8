<?php

class Rettangolo
{
    use Calculator;

    public $b;
    public $h;

    public function __construct($b, $h)
    {
        $this->b = $b;
        $this->h = $h;
    }

    public function area()
    {
        return $this->mul($this->b, $this->h);
    }

    public function perimetro()
    {
        return $this->sum(
            $this->mul(2, $this->b),
            $this->mul(2, $this->h)
        );
    }

    public function diagonale()
    {
        return $this->sqr(
            $this->sum(
                $this->mul($this->h, $this->h),
                $this->mul($this->b, $this->b)
            )
        );
    }
}
