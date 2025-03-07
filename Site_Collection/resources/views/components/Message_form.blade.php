<form action="{{ $action }}" method="POST">
    @csrf
    @method($method ?? 'POST')
    <input type="hidden" name="conversation_id" value="{{ $conversation->id }}">
    <input type="hidden" name="user_id" value="{{ auth()->id() }}">    

    <div class="form-group">
        <label for="message">Message :</label>
        <input type="text" id="message" name="message" value="{{ old('message', isset($message) ? $message->message : '') }}" required>
    </div>

    <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-primary">Envoyer</button>
        <a href="{{ route('conversation.message.index', $conversation->id) }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour à la liste
        </a>
    </div>
</form>
