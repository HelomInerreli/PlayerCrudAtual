<h2>Edit Player</h2>
<form method="POST" action="{{ url('players') }}" enctype="multipart/form-data">
    @csrf
    <div class="form-group mb-3 mt-3">
        <label for="name">Name</label>
        <input 
        type="text" 
        id="name" 
        name="name"
        autocomplete="name"
        placeholder="Type your name"
        class="form-control" @error('name') is-invalid @enderror
        value="{{ $player->name }}"
        required
        aria-describedby="nameHelp">
        <small id="nameHelp" class="form-text text-muted">We'll never share your name with anyone else.</small>

        @error('name')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>
        <div class="form-group mb-3 mt-3">
        <label for="image">Image</label>
        <input 
        type="file" 
        id="image" 
        name="image"
        class="form-control" 
        @error('image') is-invalid @enderror
        value="{{ $player->image }}"
        required
        aria-describedby="imageHelp">
        <small id="imageHelp" class="form-text text-muted">Upload an image for the player.</small>

        @error('image')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>
        <div class="form-group mb-3 mt-3">
        <label for="address">Address</label>
        <input 
        type="text" 
        id="address" 
        name="address"
        autocomplete="address"
        placeholder="Type your address"
        class="form-control" @error('address') is-invalid @enderror
        value="{{ $player->address }}"
        required
        aria-describedby="addressHelp">
        <small id="addressHelp" class="form-text text-muted">We'll never share your address with anyone else.</small>

        @error('address')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>
            <div class="form-group mb-3 mt-3">
        <label for="description">Description</label>
        <textarea
        id="description"
        name="description"
        autocomplete="description"
        placeholder="Type your description"
        class="form-control" @error('description') is-invalid @enderror
        required
        aria-describedby="descriptionHelp" rows="3">{{ $player->description }}</textarea>
        <small id="descriptionHelp" class="form-text text-muted">We'll never share your description with anyone else.</small>

        @error('description')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>
    <div class="form-check mb-3 mt-3">
        <input 
        type="checkbox" 
        id="retired" 
        name="retired"
        class="form-check-input" @error('retired') is-invalid @enderror
        value="1" {{ $player->retired ? 'checked' : '' }}
        aria-describedby="retiredHelp">
        <label class="form-check-label" for="retired">Retired</label>
        <small id="retiredHelp" class="form-text text-muted">Check if the player is retired.</small>
        @error('retired')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
        @enderror
    </div>

    <button type="submit" class="mt-2 mb-5 btn btn-primary">Submit</button>
</form>