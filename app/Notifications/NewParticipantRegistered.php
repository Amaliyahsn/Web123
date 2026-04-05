<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewParticipantRegistered extends Notification
{
    use Queueable;

    public $user;
    public $transaksi; // Tambahkan ini

    // Update constructor agar menerima transaksi
    public function __construct($user, $transaksi)
    {
        $this->user = $user;
        $this->transaksi = $transaksi;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        // Pastikan relasi 'course' sudah ada di model Transaksi kamu
        $namaKelas = $this->transaksi->course->nama_paket ?? 'Kelas Tidak Ditemukan';

        return (new MailMessage)
            ->subject('Peserta Baru Mendaftar Kelas!')
            ->line('Ada peserta yang baru saja mendaftar kelas.')
            ->line('Nama: ' . $this->user->name)
            ->line('Email: ' . $this->user->email)
            ->line('Kelas yang dipilih: ' . $namaKelas) // Admin jadi tahu kelasnya!
            ->action('Lihat Dashboard Admin', url('/admin/konfirmasi'))
            ->line('Silakan segera cek bukti transfernya.');
    }
}