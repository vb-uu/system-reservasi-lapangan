<x-mail::message>
# Booking Berhasil!

Terima kasih, booking Anda telah berhasil dibuat dengan detail berikut:

**Lapangan:** {{ $booking->field->name }}
**Tanggal:** {{ $booking->date }}
**Jam:** {{ $booking->start_time }} - {{ $booking->end_time }}

Jika ada pertanyaan, silakan hubungi admin.

Terima kasih,
{{ config('app.name') }}
</x-mail::message>
