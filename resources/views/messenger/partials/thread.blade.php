<?php $class = $thread->isUnread(Auth::id()) ? 'alert-info' : ''; ?>

<div class="bg-white rounded-lg shadow-md w-full flex-1 px-8 pt-8">
    <h2 class="font-bold text-xl">
        <a href="{{ route('messages.show', $thread->id) }}">{{ $thread->subject }}</a>
        <small>({{ $thread->userUnreadMessagesCount(Auth::id()) }} unread)</small></h2>
    {{-- <p>
        {{ $thread->latestMessage->body }}
    </p> --}}
    <p>
        <small><strong>Your Chat With:</strong> {{ $thread->participantsString(Auth::id()) }}</small>
    </p>
</div>
