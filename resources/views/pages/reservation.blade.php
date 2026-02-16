@extends('layouts.app')

@section('title', 'Reservasi Meja - KHACE')

@section('content')
    <section class="section" style="padding-top: calc(var(--navbar-height) + var(--space-8));" x-data="bookingWizard">
        <div class="container">
            <div class="text-center fade-in" style="margin-bottom: var(--space-8);">
                <h2>Reservasi <span class="text-green">Meja</span></h2>
                <p>Pilih tanggal, waktu, dan meja favorit Anda dalam beberapa langkah mudah.</p>
            </div>

            <!-- Step Indicator -->
            <div class="booking-steps fade-in">
                <div class="booking-step-item" :class="{ active: currentStep === 1, completed: currentStep > 1 }">
                    <div class="booking-step-number" x-text="currentStep > 1 ? '✓' : '1'"></div>
                    <span class="booking-step-label">Tanggal & Jam</span>
                </div>
                <div class="booking-step-connector" :class="currentStep > 1 && 'completed'"></div>

                <div class="booking-step-item" :class="{ active: currentStep === 2, completed: currentStep > 2 }">
                    <div class="booking-step-number" x-text="currentStep > 2 ? '✓' : '2'"></div>
                    <span class="booking-step-label">Pilih Meja</span>
                </div>
                <div class="booking-step-connector" :class="currentStep > 2 && 'completed'"></div>

                <div class="booking-step-item" :class="{ active: currentStep === 3, completed: currentStep > 3 }">
                    <div class="booking-step-number" x-text="currentStep > 3 ? '✓' : '3'"></div>
                    <span class="booking-step-label">Pre-order</span>
                </div>
                <div class="booking-step-connector" :class="currentStep > 3 && 'completed'"></div>

                <div class="booking-step-item" :class="{ active: currentStep === 4 }">
                    <div class="booking-step-number">4</div>
                    <span class="booking-step-label">Konfirmasi</span>
                </div>
            </div>

            <!-- STEP 1: Date & Time -->
            <div class="booking-step-content fade-in" x-show="currentStep === 1" x-transition>
                <h3 class="booking-step-title">Pilih Tanggal & Waktu</h3>
                <p class="booking-step-desc">Tentukan kapan Anda ingin berkunjung ke KHACE.</p>

                <!-- Calendar -->
                <div class="calendar">
                    <div class="calendar-header">
                        <button class="calendar-nav" @click="prevMonth()">◀</button>
                        <span class="calendar-title" x-text="monthName"></span>
                        <button class="calendar-nav" @click="nextMonth()">▶</button>
                    </div>
                    <div class="calendar-grid">
                        <div class="calendar-day-header">Sen</div>
                        <div class="calendar-day-header">Sel</div>
                        <div class="calendar-day-header">Rab</div>
                        <div class="calendar-day-header">Kam</div>
                        <div class="calendar-day-header">Jum</div>
                        <div class="calendar-day-header">Sab</div>
                        <div class="calendar-day-header">Min</div>

                        <template x-for="day in calendarDays" :key="day.dateStr || Math.random()">
                            <button class="calendar-day"
                                :class="{
                                    disabled: day.disabled,
                                    empty: day.empty,
                                    active: selectedDate === day.dateStr,
                                    today: day.today
                                }"
                                :disabled="day.disabled || day.empty"
                                @click="!day.disabled && !day.empty && selectDate(day.dateStr)"
                                x-text="day.day">
                            </button>
                        </template>
                    </div>
                </div>

                <!-- Time Slots -->
                <h4 style="margin-bottom: var(--space-4); font-family: var(--font-body); font-size: var(--text-base); font-weight: 600;">Pilih Jam Mulai</h4>
                <div class="time-slot-grid">
                    @php $slots = ['09:00','10:00','11:00','12:00','13:00','14:00','15:00','16:00','17:00','18:00','19:00','20:00']; @endphp
                    @foreach($slots as $slot)
                        <button class="time-slot"
                            :class="{ active: selectedTime === '{{ $slot }}' }"
                            @click="selectTime('{{ $slot }}')">
                            {{ $slot }}
                        </button>
                    @endforeach
                </div>

                <!-- Duration -->
                <h4 style="margin-bottom: var(--space-4); font-family: var(--font-body); font-size: var(--text-base); font-weight: 600;">Durasi Kunjungan</h4>
                <div class="duration-selector">
                    <button class="duration-option" :class="selectedDuration === 1 && 'active'" @click="setDuration(1)">1 Jam</button>
                    <button class="duration-option" :class="selectedDuration === 2 && 'active'" @click="setDuration(2)">2 Jam</button>
                    <button class="duration-option" :class="selectedDuration === 3 && 'active'" @click="setDuration(3)">3 Jam</button>
                </div>

                <div class="booking-actions">
                    <div></div>
                    <button class="btn btn-primary" :disabled="!canProceedStep1" @click="nextStep()">Lanjutkan →</button>
                </div>
            </div>

            <!-- STEP 2: Floor Plan -->
            <div class="booking-step-content fade-in" x-show="currentStep === 2" x-transition x-data="floorPlan">
                <h3 class="booking-step-title">Pilih Meja</h3>
                <p class="booking-step-desc">Klik pada meja yang tersedia (hijau) untuk memilih tempat duduk Anda.</p>

                <div class="floor-plan-container">
                    <!-- Legend -->
                    <div class="floor-plan-legend">
                        <div class="floor-plan-legend-item">
                            <div class="floor-plan-legend-dot available"></div>
                            <span>Tersedia</span>
                        </div>
                        <div class="floor-plan-legend-item">
                            <div class="floor-plan-legend-dot processing"></div>
                            <span>Diproses</span>
                        </div>
                        <div class="floor-plan-legend-item">
                            <div class="floor-plan-legend-dot occupied"></div>
                            <span>Terisi</span>
                        </div>
                        <div class="floor-plan-legend-item">
                            <div class="floor-plan-legend-dot selected"></div>
                            <span>Dipilih</span>
                        </div>
                    </div>

                    <!-- SVG Floor Plan -->
                    <div class="floor-plan-svg-wrapper">
                        <svg viewBox="0 0 650 580" xmlns="http://www.w3.org/2000/svg">
                            <!-- Background -->
                            <rect x="0" y="0" width="650" height="580" fill="#12122a" rx="12"/>

                            <!-- Walls -->
                            <rect class="wall" x="20" y="20" width="610" height="420" rx="8"/>

                            <!-- Bar Counter -->
                            <g class="fixture">
                                <rect x="40" y="40" width="570" height="50" rx="8" fill="#1e1e3a"/>
                                <text class="fixture-label" x="325" y="68">BAR COUNTER</text>
                            </g>

                            <!-- Stage -->
                            <g class="fixture">
                                <rect x="200" y="360" width="250" height="60" rx="8" fill="#1e1e3a"/>
                                <text class="fixture-label" x="325" y="395">🎵 PANGGUNG</text>
                            </g>

                            <!-- Outdoor Label -->
                            <g class="fixture">
                                <rect x="20" y="450" width="610" height="120" rx="8" fill="#0a0a1a" stroke="rgba(255,255,255,0.05)" stroke-width="1" stroke-dasharray="8,4"/>
                                <text class="fixture-label" x="325" y="470">OUTDOOR AREA</text>
                            </g>

                            <!-- Tables (dynamic) -->
                            <template x-for="table in tables" :key="table.id">
                                <g class="table-group"
                                   @click="selectTable(table)"
                                   @mouseenter="showTooltip(table, $event)"
                                   @mouseleave="hideTooltip()"
                                   :style="table.status !== 'available' && selectedTable?.id !== table.id ? 'cursor: not-allowed' : 'cursor: pointer'">
                                    <!-- Table rect -->
                                    <rect
                                        :x="table.x - 35"
                                        :y="table.y - 25"
                                        width="70"
                                        height="50"
                                        rx="8"
                                        class="table-shape"
                                        :class="getTableClass(table)"
                                    />
                                    <!-- Chairs -->
                                    <circle :cx="table.x - 20" :cy="table.y - 35" r="6" fill="rgba(255,255,255,0.08)"/>
                                    <circle :cx="table.x + 20" :cy="table.y - 35" r="6" fill="rgba(255,255,255,0.08)"/>
                                    <circle :cx="table.x - 20" :cy="table.y + 35" r="6" fill="rgba(255,255,255,0.08)"/>
                                    <circle :cx="table.x + 20" :cy="table.y + 35" r="6" fill="rgba(255,255,255,0.08)"/>
                                    <!-- Label -->
                                    <text class="table-label" :x="table.x" :y="table.y - 3" x-text="table.number"></text>
                                    <text class="table-capacity" :x="table.x" :y="table.y + 12" x-text="table.capacity + ' org'"></text>
                                </g>
                            </template>
                        </svg>

                        <!-- Tooltip -->
                        <div class="floor-plan-tooltip"
                             :class="tooltipVisible && 'visible'"
                             :style="`left: ${tooltipX}px; top: ${tooltipY}px`"
                             x-show="tooltipTable">
                            <div class="floor-plan-tooltip-title" x-text="tooltipTable?.number"></div>
                            <div class="floor-plan-tooltip-capacity" x-text="'Kapasitas: ' + tooltipTable?.capacity + ' orang | ' + tooltipTable?.zone"></div>
                        </div>
                    </div>

                    <!-- Selected table info -->
                    <div class="selected-table-info" x-show="selectedTable" x-transition>
                        <div class="selected-table-info-text">
                            Meja dipilih: <strong x-text="selectedTable?.number"></strong>
                            (Kapasitas <span x-text="selectedTable?.capacity"></span> orang,
                            <span x-text="selectedTable?.zone"></span>)
                        </div>

                        <div style="display:flex; align-items:center; gap: var(--space-3);">
                            <label style="font-size: var(--text-sm); color: var(--color-text-secondary);">Jumlah tamu:</label>
                            <select class="form-input" style="width: auto; padding: var(--space-2) var(--space-4);"
                                    x-model="$parent.guestCount">
                                <template x-for="n in (selectedTable?.capacity || 2)" :key="n">
                                    <option :value="n" x-text="n + ' orang'"></option>
                                </template>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="booking-actions">
                    <button class="btn btn-secondary" @click="$parent.prevStep()">← Kembali</button>
                    <button class="btn btn-primary" :disabled="!selectedTable" @click="$parent.selectedTable = selectedTable; $parent.nextStep()">Lanjutkan →</button>
                </div>
            </div>

            <!-- STEP 3: Pre-order -->
            <div class="booking-step-content fade-in" x-show="currentStep === 3" x-transition>
                <h3 class="booking-step-title">Pre-order Menu <span class="badge badge-green" style="margin-left: var(--space-2); vertical-align: middle;">Opsional</span></h3>
                <p class="booking-step-desc">Pesan menu terlebih dahulu agar tersaji saat Anda tiba. Anda bisa melewati langkah ini.</p>

                <div style="display: grid; gap: var(--space-3);" x-data="{
                    preOrderItems: [
                        { id: 1, name: 'Signature Latte', price: 45000, category: 'Kopi' },
                        { id: 3, name: 'Cold Brew Tonic', price: 42000, category: 'Kopi' },
                        { id: 8, name: 'Truffle Mushroom Pasta', price: 85000, category: 'Makanan' },
                        { id: 10, name: 'Chicken Katsu Rice', price: 65000, category: 'Makanan' },
                        { id: 12, name: 'Basque Cheesecake', price: 55000, category: 'Dessert' },
                        { id: 13, name: 'Tiramisu', price: 48000, category: 'Dessert' },
                    ]
                }">
                    <template x-for="item in preOrderItems" :key="item.id">
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: var(--space-4); background: var(--color-bg-input); border: 1px solid var(--color-border); border-radius: var(--radius-md);">
                            <div>
                                <div style="font-weight: 600; margin-bottom: var(--space-1);" x-text="item.name"></div>
                                <div style="font-size: var(--text-xs); color: var(--color-text-muted);" x-text="item.category"></div>
                            </div>
                            <div style="display: flex; align-items: center; gap: var(--space-4);">
                                <span class="text-mono" style="color: var(--color-gold);">Rp <span x-text="new Intl.NumberFormat('id-ID').format(item.price)"></span></span>
                                <button class="menu-card-add" style="width: 34px; height: 34px; font-size: var(--text-base);"
                                    @click="$store.cart.add({ id: item.id, name: item.name, price: item.price })">+</button>
                            </div>
                        </div>
                    </template>
                </div>

                <div x-show="$store.cart.items.length > 0" style="margin-top: var(--space-6); padding: var(--space-4); background: rgba(46, 204, 113, 0.1); border: 1px solid rgba(46, 204, 113, 0.2); border-radius: var(--radius-md);">
                    <span style="font-size: var(--text-sm);">
                        🛒 <span x-text="$store.cart.count"></span> item ditambahkan — Total: <strong class="text-green">Rp <span x-text="$store.cart.formatPrice($store.cart.total)"></span></strong>
                    </span>
                </div>

                <div class="booking-actions">
                    <button class="btn btn-secondary" @click="prevStep()">← Kembali</button>
                    <div style="display: flex; gap: var(--space-3);">
                        <button class="btn btn-secondary" @click="nextStep()">Lewati</button>
                        <button class="btn btn-primary" @click="nextStep()">Lanjutkan →</button>
                    </div>
                </div>
            </div>

            <!-- STEP 4: Checkout -->
            <div class="booking-step-content fade-in" x-show="currentStep === 4" x-transition>
                <h3 class="booking-step-title">Konfirmasi & Pembayaran</h3>
                <p class="booking-step-desc">Periksa detail reservasi Anda dan lakukan pembayaran.</p>

                <!-- Summary -->
                <div class="booking-summary">
                    <div class="booking-summary-row">
                        <span class="booking-summary-label">📅 Tanggal</span>
                        <span class="booking-summary-value" x-text="formatDate(selectedDate)"></span>
                    </div>
                    <div class="booking-summary-row">
                        <span class="booking-summary-label">🕐 Waktu</span>
                        <span class="booking-summary-value" x-text="selectedTime + ' - ' + endTime + ' (' + selectedDuration + ' jam)'"></span>
                    </div>
                    <div class="booking-summary-row">
                        <span class="booking-summary-label">🪑 Meja</span>
                        <span class="booking-summary-value" x-text="(selectedTable?.number || '-') + ' (' + (selectedTable?.capacity || '-') + ' orang)'"></span>
                    </div>
                    <div class="booking-summary-row">
                        <span class="booking-summary-label">👥 Jumlah Tamu</span>
                        <span class="booking-summary-value" x-text="guestCount + ' orang'"></span>
                    </div>
                    <template x-if="$store.cart.items.length > 0">
                        <div class="booking-summary-row" style="flex-direction: column; align-items: stretch;">
                            <span class="booking-summary-label" style="margin-bottom: var(--space-2);">🍽️ Pre-order</span>
                            <template x-for="item in $store.cart.items" :key="item.id">
                                <div style="display: flex; justify-content: space-between; padding: var(--space-1) 0; font-size: var(--text-sm);">
                                    <span style="color: var(--color-text-secondary);" x-text="item.qty + 'x ' + item.name"></span>
                                    <span class="text-mono" style="color: var(--color-text-primary);">Rp <span x-text="$store.cart.formatPrice(item.price * item.qty)"></span></span>
                                </div>
                            </template>
                        </div>
                    </template>
                    <div class="booking-summary-row">
                        <span class="booking-summary-label">Deposit Reservasi</span>
                        <span class="booking-summary-value">Rp 50.000</span>
                    </div>
                    <div class="booking-summary-row" style="font-size: var(--text-xl);">
                        <span class="booking-summary-label">TOTAL</span>
                        <span class="booking-summary-value booking-summary-total">Rp <span x-text="$store.cart.formatPrice($store.cart.total + 50000)"></span></span>
                    </div>
                </div>

                <!-- Customer Info -->
                <h4 style="font-family: var(--font-body); font-size: var(--text-base); font-weight: 600; margin-bottom: var(--space-4);">Data Diri</h4>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: var(--space-4); margin-bottom: var(--space-6);">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-input" placeholder="John Doe">
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label class="form-label">No. HP (WhatsApp) *</label>
                        <input type="tel" class="form-input" placeholder="0812-3456-7890">
                    </div>
                    <div class="form-group" style="margin-bottom: 0; grid-column: span 2;">
                        <label class="form-label">Email (opsional)</label>
                        <input type="email" class="form-input" placeholder="john@example.com">
                    </div>
                </div>

                <!-- Payment Methods -->
                <h4 style="font-family: var(--font-body); font-size: var(--text-base); font-weight: 600; margin-bottom: var(--space-4);">Metode Pembayaran</h4>
                <div class="payment-methods" x-data="{ method: 'qris' }">
                    <div class="payment-method" :class="method === 'qris' && 'active'" @click="method = 'qris'">
                        <span style="font-size: var(--text-2xl);">📱</span>
                        <span class="payment-method-name">QRIS</span>
                    </div>
                    <div class="payment-method" :class="method === 'ewallet' && 'active'" @click="method = 'ewallet'">
                        <span style="font-size: var(--text-2xl);">💳</span>
                        <span class="payment-method-name">E-Wallet</span>
                    </div>
                    <div class="payment-method" :class="method === 'transfer' && 'active'" @click="method = 'transfer'">
                        <span style="font-size: var(--text-2xl);">🏦</span>
                        <span class="payment-method-name">Transfer Bank</span>
                    </div>
                </div>

                <div class="booking-actions">
                    <button class="btn btn-secondary" @click="prevStep()">← Kembali</button>
                    <button class="btn btn-gold btn-lg pulse" @click="currentStep = 5">
                        💳 Bayar & Konfirmasi
                    </button>
                </div>
            </div>

            <!-- STEP 5: Confirmation -->
            <div class="booking-step-content fade-in" x-show="currentStep === 5" x-transition>
                <div class="booking-confirmation">
                    <div class="booking-confirmation-icon">✅</div>
                    <h3>Reservasi Berhasil!</h3>
                    <p>Terima kasih telah memesan meja di KHACE. Konfirmasi telah dikirim melalui WhatsApp.</p>

                    <div class="booking-summary" style="text-align: left; max-width: 400px; margin: 0 auto var(--space-6);">
                        <div class="booking-summary-row">
                            <span class="booking-summary-label">Kode Booking</span>
                            <span class="booking-summary-value" style="color: var(--color-accent); font-weight: 700;">KH-240214-0042</span>
                        </div>
                        <div class="booking-summary-row">
                            <span class="booking-summary-label">Tanggal</span>
                            <span class="booking-summary-value" x-text="formatDate(selectedDate)"></span>
                        </div>
                        <div class="booking-summary-row">
                            <span class="booking-summary-label">Waktu</span>
                            <span class="booking-summary-value" x-text="selectedTime + ' - ' + endTime"></span>
                        </div>
                        <div class="booking-summary-row">
                            <span class="booking-summary-label">Meja</span>
                            <span class="booking-summary-value" x-text="selectedTable?.number"></span>
                        </div>
                    </div>

                    <div style="display: flex; gap: var(--space-4); justify-content: center; flex-wrap: wrap;">
                        <a href="{{ url('/') }}" class="btn btn-secondary">← Kembali ke Beranda</a>
                        <a href="{{ url('/menu') }}" class="btn btn-primary">Lihat Menu Lainnya</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
