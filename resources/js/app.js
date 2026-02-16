import './bootstrap';
import Alpine from 'alpinejs';

// Register Alpine stores and components
Alpine.store('cart', {
    items: [],
    open: false,

    get count() {
        return this.items.reduce((sum, item) => sum + item.qty, 0);
    },

    get total() {
        return this.items.reduce((sum, item) => sum + (item.price * item.qty), 0);
    },

    add(item) {
        const existing = this.items.find(i => i.id === item.id);
        if (existing) {
            existing.qty++;
        } else {
            this.items.push({ ...item, qty: 1 });
        }
    },

    remove(id) {
        this.items = this.items.filter(i => i.id !== id);
    },

    increment(id) {
        const item = this.items.find(i => i.id === id);
        if (item) item.qty++;
    },

    decrement(id) {
        const item = this.items.find(i => i.id === id);
        if (item && item.qty > 1) {
            item.qty--;
        } else {
            this.remove(id);
        }
    },

    toggle() {
        this.open = !this.open;
    },

    formatPrice(price) {
        return new Intl.NumberFormat('id-ID').format(price);
    }
});

// Navbar scroll behavior
Alpine.data('navbar', () => ({
    scrolled: false,
    mobileOpen: false,

    init() {
        window.addEventListener('scroll', () => {
            this.scrolled = window.scrollY > 80;
        });
    },

    toggleMobile() {
        this.mobileOpen = !this.mobileOpen;
        document.body.style.overflow = this.mobileOpen ? 'hidden' : '';
    },

    closeMobile() {
        this.mobileOpen = false;
        document.body.style.overflow = '';
    }
}));

// Menu filter
Alpine.data('menuFilter', () => ({
    activeCategory: 'all',
    searchQuery: '',

    get filteredItems() {
        return this.items;
    },

    setCategory(cat) {
        this.activeCategory = cat;
    }
}));

// Booking wizard
Alpine.data('bookingWizard', () => ({
    currentStep: 1,
    totalSteps: 4,
    selectedDate: null,
    selectedTime: null,
    selectedDuration: 2,
    selectedTable: null,
    guestCount: 2,

    // Calendar
    currentMonth: new Date().getMonth(),
    currentYear: new Date().getFullYear(),

    get monthName() {
        return new Date(this.currentYear, this.currentMonth).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
    },

    get calendarDays() {
        const firstDay = new Date(this.currentYear, this.currentMonth, 1).getDay();
        const daysInMonth = new Date(this.currentYear, this.currentMonth + 1, 0).getDate();
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const days = [];

        // Empty slots before first day
        for (let i = 0; i < (firstDay === 0 ? 6 : firstDay - 1); i++) {
            days.push({ day: '', empty: true, disabled: true });
        }

        for (let d = 1; d <= daysInMonth; d++) {
            const date = new Date(this.currentYear, this.currentMonth, d);
            days.push({
                day: d,
                empty: false,
                disabled: date < today,
                today: date.getTime() === today.getTime(),
                dateStr: `${this.currentYear}-${String(this.currentMonth + 1).padStart(2, '0')}-${String(d).padStart(2, '0')}`
            });
        }
        return days;
    },

    prevMonth() {
        if (this.currentMonth === 0) {
            this.currentMonth = 11;
            this.currentYear--;
        } else {
            this.currentMonth--;
        }
    },

    nextMonth() {
        if (this.currentMonth === 11) {
            this.currentMonth = 0;
            this.currentYear++;
        } else {
            this.currentMonth++;
        }
    },

    selectDate(dateStr) {
        this.selectedDate = dateStr;
    },

    selectTime(time) {
        this.selectedTime = time;
    },

    setDuration(hours) {
        this.selectedDuration = hours;
    },

    selectTable(table) {
        if (table.status === 'available') {
            this.selectedTable = table;
        }
    },

    nextStep() {
        if (this.currentStep < this.totalSteps) this.currentStep++;
    },

    prevStep() {
        if (this.currentStep > 1) this.currentStep--;
    },

    get canProceedStep1() {
        return this.selectedDate && this.selectedTime;
    },

    get canProceedStep2() {
        return this.selectedTable !== null;
    },

    get endTime() {
        if (!this.selectedTime) return '';
        const [h, m] = this.selectedTime.split(':').map(Number);
        const endH = h + this.selectedDuration;
        return `${String(endH).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
    },

    formatDate(dateStr) {
        if (!dateStr) return '';
        const d = new Date(dateStr);
        return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
    }
}));

// Floor plan
Alpine.data('floorPlan', () => ({
    tables: [
        { id: 'table-01', number: 'M01', capacity: 2, zone: 'indoor', status: 'available', x: 120, y: 180 },
        { id: 'table-02', number: 'M02', capacity: 2, zone: 'indoor', status: 'available', x: 250, y: 180 },
        { id: 'table-03', number: 'M03', capacity: 4, zone: 'indoor', status: 'occupied', x: 380, y: 180 },
        { id: 'table-04', number: 'M04', capacity: 4, zone: 'indoor', status: 'available', x: 510, y: 180 },
        { id: 'table-05', number: 'M05', capacity: 6, zone: 'indoor', status: 'available', x: 120, y: 310 },
        { id: 'table-06', number: 'M06', capacity: 4, zone: 'indoor', status: 'processing', x: 290, y: 310 },
        { id: 'table-07', number: 'M07', capacity: 2, zone: 'indoor', status: 'available', x: 460, y: 310 },
        { id: 'table-08', number: 'M08', capacity: 2, zone: 'outdoor', status: 'available', x: 120, y: 490 },
        { id: 'table-09', number: 'M09', capacity: 4, zone: 'outdoor', status: 'available', x: 290, y: 490 },
        { id: 'table-10', number: 'M10', capacity: 4, zone: 'outdoor', status: 'occupied', x: 460, y: 490 },
    ],

    selectedTable: null,
    tooltipVisible: false,
    tooltipX: 0,
    tooltipY: 0,
    tooltipTable: null,

    selectTable(table) {
        if (table.status !== 'available') return;
        this.selectedTable = this.selectedTable?.id === table.id ? null : table;
    },

    showTooltip(table, event) {
        this.tooltipTable = table;
        const rect = event.currentTarget.closest('.floor-plan-svg-wrapper').getBoundingClientRect();
        this.tooltipX = event.clientX - rect.left + 10;
        this.tooltipY = event.clientY - rect.top - 40;
        this.tooltipVisible = true;
    },

    hideTooltip() {
        this.tooltipVisible = false;
    },

    getTableClass(table) {
        if (this.selectedTable?.id === table.id) return 'selected';
        return table.status;
    }
}));

// Intersection Observer for animations
document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
});

// Start Alpine
Alpine.start();

window.Alpine = Alpine;
