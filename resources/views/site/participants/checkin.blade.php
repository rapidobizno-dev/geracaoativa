<h1>Check-in Realizado!</h1>
<p>Bem-vindo, {{ $participant->name }}.</p>
<p>Validado em: {{ $participant->checked_in_at->format('d/m H:i') }}</p>
<p>Obrigado por participar do evento "{{ $participant->event->name }}". Aproveite!</p>
