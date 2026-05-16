@component('mail::message')
# تم تأكيد حجز الخدمة

مرحبًا {{ $booking->user->name }},

تم تأكيد حجزك للخدمة التالية:

**الخدمة:** {{ $services }}
**التاريخ:** {{ $booking->booking_date }}
**الوقت:** {{ $booking->booking_time }}
**الموقع:** {{ $booking->salon->name }}

@component('mail::button', ['url' => route('bookings.show', $booking->id)])
عرض الحجز
@endcomponent

شكرًا لاستخدامك خدمتنا!
@endcomponent
