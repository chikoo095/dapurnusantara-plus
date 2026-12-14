@extends('layouts.app')

@section('content')
<!-- Header Halaman 03 -->
<div class="top-bar-box">
    <a href="{{ route('home') }}" style="text-decoration:none; font-weight:700; color:var(--brown-text); font-size:13.5px;">&larr; Beranda</a>
    <span style="font-size:14px; font-weight:800;">UPGRADE AKUN PREMIUM</span>
    <span style="font-size:13px; color:var(--muted-text); font-weight:600;">User: {{ auth()->user()->name }}</span>
</div>

@if(session('success'))
    <div class="alert-ok">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('subscribe') }}" enctype="multipart/form-data">
    @csrf

    <!-- 2 Kartu Paket Membership (Sebelahan) -->
    <div class="plan-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-bottom: 18px;">
        @foreach($plans as $index => $p)
            @php $isTahunan = $p->duration_days >= 365; @endphp
            <label class="plan-box {{ $isTahunan ? 'active-plan' : '' }}" id="plan-card-{{ $p->id }}" onclick="pickPlan({{ $p->id }})" style="display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span class="badge-tag {{ $isTahunan ? 'badge-prem' : 'badge-free' }}">
                        {{ $isTahunan ? 'PALING HEMAT (DISKON 30%)' : 'PAKET ' . ($index + 1) }}
                    </span>
                    <h3 style="font-size:17px; font-weight:800;">{{ $p->plan_name }}</h3>
                    <div style="font-size:22px; font-weight:800; color:{{ $isTahunan ? 'var(--gold-text)' : 'var(--brown-text)' }}; margin:6px 0;">
                        Rp {{ number_format($p->price, 0, ',', '.') }} / {{ $p->duration_days }} hari
                    </div>
                    <ul>
                        <li>{{ $p->description }}</li>
                        <li>Akses video tutorial HD tanpa iklan</li>
                        <li>Kalkulator takaran bahan otomatis</li>
                    </ul>
                </div>

                <div style="margin-top: 14px;">
                    <input type="radio" name="plan_id" value="{{ $p->id }}" id="plan-radio-{{ $p->id }}" {{ $isTahunan ? 'checked' : '' }} style="display:none;">
                    <div class="btn {{ $isTahunan ? 'btn-gold' : 'btn-cream' }}"
                         id="plan-btn-{{ $p->id }}"
                         data-name="{{ $p->plan_name }}"
                         style="width:100%;">
                        {{ $isTahunan ? '(v) ' . $p->plan_name . ' Dipilih' : '( ) Pilih ' . $p->plan_name }}
                    </div>
                </div>
            </label>
        @endforeach
    </div>

    <!-- Box Konfirmasi Pembayaran (Kiri) & QRIS (Kanan) -->
    <div class="payment-panel" style="display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 260px;">
            <h4 style="font-size:15px; font-weight:800; margin-bottom:4px;">Konfirmasi Pembayaran</h4>
            <p style="font-size:13px; color:var(--muted-text); margin-bottom:14px;">
                Transfer sesuai nominal ke <strong>Rekening BCA 1234567890 a.n. DapurNusantara+</strong> atau scan kode QRIS di samping:
            </p>

            <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:14px;">
                <label style="font-size:13px; font-weight:700; white-space:nowrap;">Upload Bukti Transfer:</label>
                <input type="file" name="payment_proof" accept="image/*" required style="flex:1; margin:0;">
            </div>

            <button type="submit" class="btn btn-brown" style="width:100%; padding:11px;">
                Kirim Bukti Pembayaran (Status: Pending)
            </button>
        </div>

        <!-- Kotak Kode QRIS di Sebelah Kanan -->
        <div style="width: 175px; text-align: center; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; padding: 10px; position: relative; z-index: 20; margin: 0 auto;">
            <img src="{{ asset('images/qris-dapurnusantara.png') }}"
                 alt="QRIS DapurNusantara+"
                 onclick="bukaModalQris()"
                 title="Klik untuk memperbesar QRIS"
                 style="width: 145px; max-width: 100%; height: auto; display: block; margin: 0 auto; border-radius: 6px; cursor: pointer;">
            <span onclick="bukaModalQris()" style="display: block; font-size: 11px; color: #6b7280; margin-top: 6px; cursor: pointer;">
                Klik untuk perbesar
            </span>
            <a href="{{ asset('images/qris-dapurnusantara.png') }}"
               download="QRIS-DapurNusantara.png"
               style="display: inline-block; font-size: 11.5px; color: #2563eb; text-decoration: underline; margin-top: 2px;">
                Unduh QRIS
            </a>
        </div>
    </div>
</form>

<!-- Pop-up Modal Gambar QRIS Besar -->
<div id="modal-qris" onclick="tutupModalQris()"
     style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.8); z-index: 99999; justify-content: center; align-items: center; padding: 16px;">

    <div onclick="event.stopPropagation()"
         style="position: relative; background: #ffffff; padding: 18px; border-radius: 12px; max-width: 420px; width: 100%; text-align: center; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.35);">

        <button type="button" onclick="tutupModalQris()"
                style="position: absolute; top: 10px; right: 12px; background: #ef4444; color: #ffffff; border: none; border-radius: 50%; width: 30px; height: 30px; font-size: 18px; font-weight: bold; cursor: pointer; line-height: 1;">
            &times;
        </button>

        <p style="font-weight: 700; color: #1f2937; margin-bottom: 12px; font-size: 16px;">
            QRIS DapurNusantara+
        </p>

        <img src="{{ asset('images/qris-dapurnusantara.png') }}"
             alt="QRIS DapurNusantara+ Besar"
             style="width: 100%; max-height: 75vh; object-fit: contain; border-radius: 8px; border: 1px solid #e5e7eb;">

        <p style="font-size: 12px; color: #6b7280; margin-top: 10px;">
            Klik tombol X atau area gelap di luar gambar untuk menutup
        </p>
    </div>
</div>

<script>
    function pickPlan(id) {
        document.querySelectorAll('.plan-box').forEach(el => el.classList.remove('active-plan'));
        document.getElementById('plan-card-' + id).classList.add('active-plan');
        document.getElementById('plan-radio-' + id).checked = true;

        document.querySelectorAll('[id^="plan-btn-"]').forEach(btn => {
            const currentId = btn.id.replace('plan-btn-', '');
            const planName = btn.getAttribute('data-name');
            if (currentId == id) {
                btn.className = 'btn btn-gold';
                btn.textContent = '(v) ' + planName + ' Dipilih';
            } else {
                btn.className = 'btn btn-cream';
                btn.textContent = '( ) Pilih ' + planName;
            }
        });
    }

    function bukaModalQris() {
        document.getElementById('modal-qris').style.display = 'flex';
    }

    function tutupModalQris() {
        document.getElementById('modal-qris').style.display = 'none';
    }

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            tutupModalQris();
        }
    });
</script>
@endsection