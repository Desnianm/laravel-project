<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="container mt-4">
        <h1 class="mb-4">Daftar Mapel</h1>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                <th>No</th>
                <th>Subject Name</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($subject as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</x-layout>
