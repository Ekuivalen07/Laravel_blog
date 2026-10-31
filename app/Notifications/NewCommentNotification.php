<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Comment;

class NewCommentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Comment $comment;

    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $post = $this->comment->post;
        $commenterName = $this->comment->user->name ?? 'Seseorang';

        return (new MailMessage)
            ->subject('Komentar Baru pada Artikel: ' . $post->title)
            ->greeting('Halo, ' . $notifiable->name . '!')
            ->line($commenterName . ' baru saja meninggalkan komentar pada artikel Anda:')
            ->line('"' . $this->comment->content . '"')
            ->action('Lihat Artikel & Balas', url('/blog/' . $post->slug))
            ->line('Terima kasih telah berbagi konten berkualitas di platform blog kami!');
    }
}
