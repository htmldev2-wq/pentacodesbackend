<x-mail::message>
# New website enquiry

You have received a new enquiry submitted through the website.

**Name:** {{ $lead->name ?: '-' }}<br>
**Email:** {{ $lead->email ?: '-' }}<br>
**Phone:** {{ $lead->phone ?: '-' }}<br>
**Website:** {{ $lead->website ?: '-' }}

**Message:**<br>
{{ $lead->message ?: '-' }}

---

**Form location:** {{ $lead->form_id ?: '-' }}<br>
**Page URL:** @if ($lead->source_page)[{{ $lead->source_page }}]({{ $lead->source_page }})@else - @endif<br>
**Submitted:** {{ $lead->created_at?->format('d M Y, h:i A') }}
</x-mail::message>
