<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sintaks dasar blade</title>
</head>
<body>
    <p>halo selamat datang {{ $nama }}</p>
    <p>id user: {{ $id_user }}</p>
    <a href="{{ url('/sintaks')}}">Sintaks</a>

    <br>
    @isset($id_user)
        <b>id user tersedia</b>
    @endisset

    {{-- ini data kosong --}}
    @empty($buah)
        <b>datanya kosong</b>
    @endempty

    <br>
    {{-- Struktur Kontrol --}}
    @if ($nilai > 80)
        <b>Nilainya A</b>
    @elseif($nilai > 70)
        <b>Nilainya B</b>
    @else
        <b>Tidak Lulus</b>
    @endif

    @for ($i = 0; $i < $count; $i++)
        <p>{{ $buah[$i] }}</p>
    @endfor

</body>
</html>