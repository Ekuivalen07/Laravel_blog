<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Post;
use Illuminate\Support\Str;

class NewPostPublishedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public Post $post;

    public function __construct(Post $post)
    {
        $this->post = $post;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $unsubscribeUrl = url('/unsubscribe/' . ($notifiable->token ?? ''));

        return (new MailMessage)
            ->subject('Artikel Baru Telah Rilis: ' . $this->post->title)
            ->greeting('Halo Sobat DevBlog!')
            ->line('Kami baru saja menerbitkan artikel terbaru yang mungkin menarik untuk Anda baca:')
            ->line('**' . $this->post->title . '**')
            ->line(Str::limit(strip_tags($this->post->content), 150))
            ->action('Baca Artikel Lengkap', url('/blog/' . $this->post->slug))
            ->line('---')
            ->line('Tidak ingin menerima email seperti ini lagi? Klik tautan di bawah untuk berhenti berlangganan:')
            ->action('Berhenti Berlangganan (Unsubscribe)', $unsubscribeUrl);
    }
}
