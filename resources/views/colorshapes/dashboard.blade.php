<!-- <!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<title>لوحة تقدم الطفل</title>
<style>
body {
    font-family: 'Tahoma', sans-serif;
    background: #f0f8ff;
    text-align: center;
    margin: 0;
    padding: 0;
}
h1 {
    background: #06d6a0;
    color: white;
    padding: 20px;
    margin: 0;
    border-radius: 0 0 30px 30px;
}
table {
    margin: 30px auto;
    border-collapse: collapse;
    width: 80%;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
th, td {
    border: 1px solid #ccc;
    padding: 12px;
    font-size: 18px;
}
th {
    background: #118ab2;
    color: white;
}
tr:nth-child(even) {
    background: #e0f7fa;
}
</style>
</head>
<body>

<h1>📊 تقدم الطفل: {{ $child->child_name ?? 'طفل' }}</h1>

<table>
    <thead>
        <tr>
            <th>المستوى</th>
            <th>السؤال الحالي</th>
            <th>النقاط</th>
            <th>آخر تحديث</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $d)
        <tr>
            <td>{{ $d->level }}</td>
            <td>{{ $d->question_index }}</td>
            <td>{{ $d->score }}</td>
            <td>{{ $d->updated_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html> -->

@extends('layouts.app')

@section('content')

<h2>📊 لوحة متابعة الطفل – {{ $parent->name }}</h2>

<table border="1" width="100%" style="border-collapse:collapse;text-align:center;">
    <tr>
        <th>اسم الطفل</th>
        <th>المستوى</th>
        <th>النقاط</th>
        <th>عدد الأسئلة</th>
        <th>تاريخ آخر لعب</th>
    </tr>

@foreach($data as $item)
<tr>
    <td>{{ $item->child_name }}</td>
    <td>{{ $item->level }}</td>
    <td>{{ $item->score }}</td>
    <td>{{ $item->question_index }}</td>
    <td>{{ $item->updated_at }}</td>
</tr>
@endforeach

</table>

@endsection
