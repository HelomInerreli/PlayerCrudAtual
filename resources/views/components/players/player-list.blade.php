 <h1>Players List</h1>
    @if (!auth::guest())
        <a href="{{ url('players/create') }}" type="button" class="btn btn-primary mb-3">Create New Player</a>
        <a href="{{ url('players/export') }}" type="button" class="btn btn-success mb-3">Export to Excel</a>
        <div class="card">
            <form action="{{ url('players/import') }}" method="POST" enctype="multipart/form-data" class="card-body">
                @csrf
                <input type="file" name="file" required>
                <button type="submit" class="btn btn-warning mb-3">Import from Excel</button>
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
                <a href="{{ url('players/' . $player->id) }}" type="button" class="btn btn-success">Show</a>
                @auth
                    <a href="{{ url('players/edit/' . $player->id) }}" type="button" class="btn btn-primary">Edit</a>
                    <form action="{{ route('players.destroy', $player->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Sure to delete?')">Delete</button>
                    </form>
                @endauth
            </td>
        </tbody>
        @endforeach
    </table>

    {{ $players->links() }}


