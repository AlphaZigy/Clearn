<h2 class="pt-2">Reply</h2>
<form action="{{ route('messages.update', $thread->id) }}" method="post">
    {{ method_field('put') }}
    {{ csrf_field() }}
        
    <!-- Message Form Input -->
    <div class="form-group">
        <textarea name="message" rows="10" cols="100" placeholder="Type your message here">{{ old('message') }}</textarea>
    </div>
    <!-- Submit Form Input -->
    <div class="form-group">
        <x-primary-button class="btn btn-primary">
            {{ __('Send Message') }}
        </x-primary-button>
    </div>
</form>