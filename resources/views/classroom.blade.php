<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="container mt-4">
    

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                   <tr>
                <th>No</th>
                <th>Classroom Name</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($classroom as $data)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $data->name }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</x-layout>
