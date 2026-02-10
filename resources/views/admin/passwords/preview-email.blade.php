@extends('layouts.admin')

@section('title', 'Preview Email Reset Password')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow p-6">
        <h2 class="text-xl font-semibold mb-4">Preview: Email Reset Password untuk {{ $user->name }}</h2>

        <div class="border rounded-lg p-4 mb-4">
            <p class="text-sm text-gray-600 mb-2">Tautan reset (berlaku 15 menit):</p>
            <div class="bg-gray-50 p-3 rounded">
                <input id="previewResetUrl" class="w-full bg-transparent text-sm" readonly value="{{ $resetUrl }}" />
            </div>
            <div class="flex gap-3 mt-3">
                <button onclick="copyResetUrl()" class="px-4 py-2 bg-blue-600 text-white rounded">Salin Tautan</button>

                @if($request->phone_whatsapp)
                    <a href="https://wa.me/{{ $request->phone_whatsapp }}?text={{ urlencode('Halo, berikut tautan reset password: ' . $resetUrl) }}" target="_blank" class="px-4 py-2 bg-green-600 text-white rounded">Buka WhatsApp</a>
                @endif

                <button id="sendEmailBtn" onclick="sendEmail()" class="px-4 py-2 bg-indigo-600 text-white rounded">Kirim Email Sekarang</button>
            </div>
        </div>

        <div class="prose">
            @include('emails.reset-password', ['user' => $user, 'resetUrl' => $resetUrl])
        </div>
    </div>
</div>

<script>
function copyResetUrl() {
    const el = document.getElementById('previewResetUrl');
    el.select();
    document.execCommand('copy');
    alert('Tautan disalin ke clipboard');
}

function sendEmail() {
    const btn = document.getElementById('sendEmailBtn');
    btn.disabled = true;
    btn.textContent = 'Mengirim...';

    fetch('{{ route('admin.password-resets.send-email', $request->id) }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({})
    })
    .then(r => r.json())
    .then(data => {
        alert(data.message || 'Selesai');
        btn.disabled = false;
        btn.textContent = 'Kirim Email Sekarang';
    })
    .catch(err => {
        console.error(err);
        alert('Gagal mengirim email');
        btn.disabled = false;
        btn.textContent = 'Kirim Email Sekarang';
    });
}
</script>

@endsection
