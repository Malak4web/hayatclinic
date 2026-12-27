<template>
    <div class="form-card" style="max-width:920px; margin-inline:auto;">
        <template v-if="!confirmed">
            <form @submit.prevent="submitBooking" class="form-grid">
                <div class="form-group">
                    <label class="form-label">{{ t.booking.branch }} *</label>
                    <select v-model="form.branch_id" class="form-control" required>
                        <option v-for="b in branches" :key="b.id" :value="b.id">
                            {{ lang === 'ar' ? `${b.name_ar} — ${b.address_ar}` : `${b.name_en} — ${b.address_en}` }}
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ t.booking.service }}</label>
                    <select v-model="form.service_id" class="form-control">
                        <option v-for="s in services" :key="s.id" :value="s.id">
                            {{ lang === 'ar' ? s.name_ar : s.name_en }}
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ t.booking.doctor }}</label>
                    <select v-model="form.doctor_id" class="form-control">
                        <option value="">{{ t.booking.anyDoctor }}</option>
                        <option v-for="d in doctors" :key="d.id" :value="d.id">
                            {{ lang === 'ar' ? d.name_ar : d.name_en }}
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ t.booking.date }} *</label>
                    <input v-model="form.appointment_date" type="date" :min="today" class="form-control" required />
                </div>

                <div class="form-group form-group--full">
                    <label class="form-label">{{ t.booking.slots }} *</label>
                    <div class="slots-grid">
                        <button
                            v-for="slot in slots"
                            :key="slot.time"
                            type="button"
                            class="slot-pill"
                            dir="ltr"
                            :class="{ 'is-selected': form.time_slot === slot.time }"
                            :disabled="!slot.available"
                            @click="form.time_slot = slot.time"
                        >
                            {{ slot.time }}
                        </button>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">{{ t.booking.name }} *</label>
                    <input v-model="form.patient_name" type="text" class="form-control" required />
                </div>

                <div class="form-group">
                    <label class="form-label">{{ t.booking.phone }} *</label>
                    <input v-model="form.patient_phone" type="tel" class="form-control" placeholder="01xxxxxxxxx" required />
                </div>

                <div class="form-group form-group--full">
                    <label class="form-label">{{ t.booking.notes }}</label>
                    <textarea v-model="form.notes" rows="2" class="form-control"></textarea>
                </div>

                <div v-if="errorMsg" class="form-group form-group--full" style="color:var(--danger); font-weight:700;">
                    {{ errorMsg }}
                </div>

                <div class="form-group form-group--full">
                    <div style="display:flex; align-items:center; justify-content:center; gap:0.5rem; padding:0.65rem 1rem; border-radius:12px; background:var(--gold-100); border:1px solid var(--border-gold); font-size:0.82rem; font-weight:700; color:var(--teal-950); margin-bottom:0.8rem;">
                        <span style="color:var(--gold-600);">★★★★★</span>
                        <span>{{ lang === 'ar' ? '«مواعيد محترمة ومظبوطة بدون انتظار وتعقيم على أعلى مستوى» — تقييم 4.8★ على Google' : '“Punctual appointments with zero waiting & spotless sterilization” — 4.8★ on Google' }}</span>
                    </div>
                    <button type="submit" class="btn btn--primary" :disabled="loading || !form.time_slot" style="width:100%; padding-block:1rem;">
                        {{ loading ? (lang === 'ar' ? 'جاري تأكيد الميعاد...' : 'Confirming...') : t.booking.confirm }}
                    </button>
                </div>
            </form>
        </template>

        <template v-else>
            <div style="text-align:center; padding-block:1rem;">
                <span class="eyebrow" style="background:#D1FAE5; color:#065F46; border-color:#A7F3D0;">✓ {{ t.booking.successTitle }}</span>
                <p style="color:var(--ink-500); margin-bottom:0.5rem;">{{ t.booking.codeLabel }}</p>
                <div style="font-size:1.9rem; font-weight:800; color:var(--teal-900); letter-spacing:0.08em; padding:0.75rem 1.5rem; background:var(--bg-ivory); border:1.5px solid var(--border-gold); border-radius:16px; display:inline-block; margin-bottom:1.25rem;">
                    {{ confirmed.booking_code }}
                </div>
                <p style="color:var(--ink-700); font-weight:700; margin-bottom:1.5rem;">
                    {{ form.appointment_date }} • {{ form.time_slot }}
                </p>
                <div style="display:flex; justify-content:center; flex-wrap:wrap; gap:0.85rem;">
                    <a :href="whatsappConfirmUrl" target="_blank" rel="noopener" class="btn btn--whatsapp">
                        {{ t.booking.whatsappConfirm }}
                    </a>
                    <button type="button" class="btn btn--outline" @click="resetBooking">
                        {{ lang === 'ar' ? 'حجز موعد آخر' : 'Book Another Visit' }}
                    </button>
                </div>
            </div>
        </template>
    </div>
</template>

<script setup>
import { computed, reactive, ref, watch } from 'vue';
import { api } from '../api';

const props = defineProps({
    lang: { type: String, required: true },
    t: { type: Object, required: true },
    branches: { type: Array, required: true },
    services: { type: Array, required: true },
    doctors: { type: Array, required: true },
    preselect: { type: Object, default: () => ({}) },
});

const today = new Date().toISOString().split('T')[0];

const form = reactive({
    branch_id: 1,
    service_id: 1,
    doctor_id: '',
    appointment_date: today,
    time_slot: '05:00 PM',
    patient_name: '',
    patient_phone: '',
    notes: '',
});

const slots = ref([]);
const loading = ref(false);
const errorMsg = ref('');
const confirmed = ref(null);

watch(
    () => props.preselect,
    (p) => {
        if (p?.serviceId) form.service_id = p.serviceId;
        if (p?.doctorId) form.doctor_id = p.doctorId;
        if (p?.branchId) form.branch_id = p.branchId;
        if (p?.notes) form.notes = p.notes;
    },
    { deep: true, immediate: true }
);

async function loadSlots() {
    if (!form.branch_id || !form.appointment_date) return;
    const res = await api.getSlots(form.branch_id, form.appointment_date, form.doctor_id);
    slots.value = res.slots || [];
    const stillAvailable = slots.value.some((s) => s.time === form.time_slot && s.available);
    if (!stillAvailable) {
        const firstOpen = slots.value.find((s) => s.available);
        form.time_slot = firstOpen ? firstOpen.time : '';
    }
}

watch(() => [form.branch_id, form.appointment_date, form.doctor_id], loadSlots, { immediate: true });

const activeBranch = computed(() => props.branches.find((b) => b.id === Number(form.branch_id)) || props.branches[0] || { whatsapp: '201275369963', name_ar: 'الشيخ زايد' });

const whatsappConfirmUrl = computed(() => {
    const msg = encodeURIComponent(
        `مرحباً عيادات حياة (${activeBranch.value.name_ar})، أؤكد حجزي رقم ${confirmed.value?.booking_code} يوم ${form.appointment_date} الساعة ${form.time_slot} — الاسم: ${form.patient_name}`
    );
    return `https://wa.me/${activeBranch.value.whatsapp}?text=${msg}`;
});

async function submitBooking() {
    loading.value = true;
    errorMsg.value = '';
    try {
        const res = await api.bookAppointment({
            branch_id: Number(form.branch_id),
            service_id: form.service_id ? Number(form.service_id) : null,
            doctor_id: form.doctor_id ? Number(form.doctor_id) : null,
            appointment_date: form.appointment_date,
            time_slot: form.time_slot,
            patient_name: form.patient_name,
            patient_phone: form.patient_phone,
            notes: form.notes,
        });
        confirmed.value = res.appointment;
    } catch (err) {
        errorMsg.value = err.message || 'Could not complete booking.';
    } finally {
        loading.value = false;
    }
}

function resetBooking() {
    confirmed.value = null;
    form.patient_name = '';
    form.patient_phone = '';
    form.notes = '';
    loadSlots();
}
</script>
