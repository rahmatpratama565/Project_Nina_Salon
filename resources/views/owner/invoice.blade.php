<h2>Invoice - {{ $user->name }}</h2>

<table border="1" width="100%">
    <tr>
        <th>Tanggal</th>
        <th>Service</th>
        <th>Harga</th>
    </tr>

    @foreach($user->reservations as $r)
    <tr>
        <td>{{ $r->reservation_date }}</td>
        <td>{{ $r->service->name }}</td>
        <td>{{ $r->service->price }}</td>
    </tr>
    @endforeach
</table>