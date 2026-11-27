<?php

declare(strict_types=1);

namespace Tests;

use App\Exceptions\NilaiTidakValidException;
use App\Exceptions\SaldoTidakCukupException;
use App\Rekening;
use App\Siswa;
use PHPUnit\Framework\TestCase;

final class SiswaDanRekeningTest extends TestCase
{
    // 1. Skenario berhasil: setNilai dalam rentang 0-100
    public function testSetNilaiValidBerhasil(): void
    {
        $siswa = new Siswa('Novy Astoty');
        $siswa->setNilai(88);

        $this->assertSame(88, $siswa->getNilai());
    }

    // 2. Skenario berhasil: tarik sebagian saldo menyisakan saldo sesuai
    public function testTarikSaldoValidBerhasil(): void
    {
        $rekening = new Rekening(100000);
        $rekening->tarik(40000);

        $this->assertSame(60000.0, $rekening->getSaldo());
    }

    // 3. Skenario berhasil: saldo awal terbaca dengan benar oleh getSaldo()
    public function testGetSaldoAwalBerhasil(): void
    {
        $rekening = new Rekening(150000);

        $this->assertSame(150000.0, $rekening->getSaldo());
    }

    // 4. Skenario gagal: setNilai(150) melempar NilaiTidakValidException
    public function testSetNilaiLebihDariSeratusMelemparException(): void
    {
        $this->expectException(NilaiTidakValidException::class);

        $siswa = new Siswa('Novy Astoty');
        $siswa->setNilai(150);
    }

    // 5. Skenario gagal: tarik melebihi saldo melempar SaldoTidakCukupException
    public function testTarikMelebihiSaldoMelemparException(): void
    {
        $this->expectException(SaldoTidakCukupException::class);

        $rekening = new Rekening(100000);
        $rekening->tarik(250000);
    }
}
