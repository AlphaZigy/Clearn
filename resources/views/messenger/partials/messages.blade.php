<div class="pt-4">
    <a class="pull-left" href="#">
        <img src="/images/Gray profile icon.png"
             alt="{{ $message->user->name }}" class="h-16">
    </a>
    <div class="media-body">
        <h5 class="text-black">{{ $message->user->name }}</h5>
        <p>{{ $message->body }}</p>
        <div class="text-muted">
            <small>Sent {{ $message->created_at->diffForHumans() }}</small>
        </div>
    </div>
</div>
