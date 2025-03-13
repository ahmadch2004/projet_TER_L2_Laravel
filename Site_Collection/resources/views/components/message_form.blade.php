<form action="{{ $action }}" method="POST">
    @csrf
    <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
    <input type="hidden" name="user_id" value="{{ auth()->id() }}">

    <div class="form-group">
        <label for="message">Message :</label>
        <input type="text" id="message" name="message" value="{{ old('message') }}" required>
    </div>

    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">📩 Envoyer</button>
    </div>
</form>
