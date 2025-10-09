<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="container mt-4">
        <h1 class="mb-4">Daftar Guru</h1>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Gender</th>
                    <th>Alamat</th>
                    <th>No telepon</th>
                    <th>Mapel</th>
                </tr>
            </thead>
            <tbody>
                @foreach($teacher as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->gender }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->phone }}</td>
                        <td>{{ $item->subjects->name }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
