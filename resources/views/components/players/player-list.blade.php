<div class="container mt-4">
    <div class="row">
        <div class="col-8">
            <h1 class="text-center text-primary">PLAYERS LIST</h1>
        </div>
        <div class="col-4">
            @if (!auth::guest())
            <a href="{{ url('players/create') }}" type="button" class="btn btn-primary mb-3"><i class="bi bi-person-add"></i> Create New Player</a>
            <a href="{{ url('players/export') }}" type="button" class="btn btn-success mb-3"><i class="bi bi-file-earmark-bar-graph-fill"></i> Export to Excel</a>
            @endif
        </div>
    </div>
    @if (!auth::guest())
        {{-- <a href="{{ url('players/create') }}" type="button" class="btn btn-primary mb-3"><i class="bi bi-person-add"></i> Create New Player</a>
        <a href="{{ url('players/export') }}" type="button" class="btn btn-success mb-3"><i class="bi bi-file-earmark-bar-graph-fill"></i> Export to Excel</a> --}}
        <div class="card mb-3" style="max-width: 540px;">
            <form action="{{ url('players/import') }}" method="POST" enctype="multipart/form-data" class="card-body">
                @csrf
                <input type="file" name="file" required>
                <button type="submit" class="btn btn-outline-success"><i class="bi bi-file-earmark-arrow-up"></i> Import from Excel</button>
            </form>
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <table class="table table-striped">
        <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col">Image</th>
            <th scope="col">Name</th>
            <th scope="col">Address</th>
            <th scope="col">Retired</th>
            <th scope="col">Actions</th>
        </tr>
        </thead>
        @foreach($players as $player)
        <tbody>
        <tr>
            <th scope="row">{{ $player->id }}</th>
            <td>
                @if($player->image)
                    <img src="{{ asset('storage/' . $player->image) }}" alt="{{ $player->name }}" class='img-fluid img-thumbnail' width="60px" height="60px"/>
                @else
                    <i class="bi bi-person-circle" style="font-size: 2rem;"></i>
                @endif
            <td>{{ $player->name }}</td>
            <td>{{ $player->address }}</td>
            <td>
                @if($player->retired)
                    <i class="bi bi-emoji-angry-fill text-danger"></i>
                @else
                    <i class="bi bi-emoji-laughing-fill text-success"></i>
                @endif
            </td>
            <td>
                <a href="{{ url('players/' . $player->id) }}" type="button" class="btn btn-success" data-toggle="tooltip" data-placement="bottom" title="Show"><i class="bi bi-eye-fill"></i></a>
                @auth
                    <a href="{{ url('players/edit/' . $player->id) }}" type="button" class="btn btn-primary" title="Edit"><i class="bi bi-pencil-square"></i></a>
                    <form action="{{ route('players.destroy', $player->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Sure to delete?')" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="bi bi-person-x-fill"></i></button>
                    </form>
                @endauth
            </td>
        </tbody>
        @endforeach
    </table>
</div>

    {{ $players->links() }}


