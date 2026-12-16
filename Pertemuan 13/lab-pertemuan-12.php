<?php
// LAB 13 — Refactor ke prinsip SOLID (OCP & DIP)

interface Diskon
{
    public function hitung(float $total): float;
}

class DiskonPelajar implements Diskon
{
    public function hitung(float $total): float
    {
        return $total * 0.9;
    }
}

class DiskonMember implements Diskon
{
    public function hitung(float $total): float
    {
        return max(0, $total - 5000);
    }
}

class TanpaDiskon implements Diskon
{
    public function hitung(float $total): float
    {
        return $total;
    }
}

class Kasir
{
    public function bayar(float $total, Diskon $d): float
    {
        return $d->hitung($total);
    }
}

// Pengujian singkat
$kasir = new Kasir();
echo "Pelajar : " . $kasir->bayar(100000, new DiskonPelajar()) . "\n";
echo "Member  : " . $kasir->bayar(100000, new DiskonMember()) . "\n";
echo "Normal  : " . $kasir->bayar(100000, new TanpaDiskon()) . "\n";