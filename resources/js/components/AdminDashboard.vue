<template>
    <div v-if="!authed" style="min-height:100vh; display:grid; place-items:center; background:radial-gradient(circle at 20% 20%, #0F5B61, #052528); padding:1.5rem;">
        <div class="form-card" style="max-width:440px; width:100%;">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem;">
                <span class="eyebrow" style="margin:0;">Hayat Clinic Admin</span>
                <button type="button" class="nav-link" @click="$emit('exit-admin')">← {{ lang === 'ar' ? 'العودة للموقع' : 'Back to Site' }}</button>
            </div>
            <h2 style="font-size:1.55rem; color:var(--teal-900); font-weight:800; margin-bottom:0.4rem;">
                {{ lang === 'ar' ? 'تسجيل دخول إدارة عيادات الحياة' : 'Al-Hayat Clinics Management Login' }}
            </h2>
            <p style="font-size:0.86rem; color:var(--ink-500); margin-bottom:1.4rem;">
                {{ lang === 'ar' ? 'منطقة محمية — يرجى إدخال بيانات الحساب المصرح له.' : 'Protected area — please sign in with authorized credentials.' }}
            </p>
            <form @submit.prevent="login" style="display:flex; flex-direction:column; gap:1rem;">
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input v-model="email" type="email" class="form-control" required />
                </div>
                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input v-model="password" type="password" class="form-control" required />
                </div>
                <div v-if="loginError" style="color:var(--danger); font-size:0.86rem; font-weight:700;">{{ loginError }}</div>
                <button type="submit" class="btn btn--primary" :disabled="loggingIn">
                    {{ loggingIn ? '...' : (lang === 'ar' ? 'دخول للوحة التحكم' : 'Sign In') }}
                </button>
            </form>
        </div>
    </div>

    <div v-else class="admin-shell">
        <aside class="admin-sidebar">
            <div style="margin-bottom:1.5rem;">
                <strong style="font-size:1.15rem; color:var(--gold-400); display:block;">Hayat Clinic OS</strong>
                <span style="font-size:0.78rem; color:rgba(255,255,255,0.65);">Pure Laravel + Vue 3 + MySQL</span>
            </div>

            <button type="button" class="admin-nav-btn" :class="{ 'is-active': tab === 'appointments' }" @click="tab = 'appointments'">
                📅 {{ lang === 'ar' ? 'الحجوزات' : 'Appointments' }} ({{ overview.appointments.length }})
            </button>
            <button type="button" class="admin-nav-btn" :class="{ 'is-active': tab === 'consultations' }" @click="tab = 'consultations'">
                🩻 {{ lang === 'ar' ? 'الكشف الأونلاين بالأشعة' : 'Online X-Ray Cases' }} ({{ overview.consultations.length }})
            </button>
            <button type="button" class="admin-nav-btn" :class="{ 'is-active': tab === 'services' }" @click="tab = 'services'">
                ✨ {{ lang === 'ar' ? 'الخدمات والأسعار' : 'Services & Pricing' }} ({{ overview.services.length }})
            </button>

            <div style="margin-top:auto; display:flex; flex-direction:column; gap:0.5rem; padding-top:1.5rem; border-top:1px solid rgba(255,255,255,0.12);">
                <button type="button" class="admin-nav-btn" @click="$emit('exit-admin')">
                    🌐 {{ lang === 'ar' ? 'عرض الموقع العام' : 'View Public Site' }}
                </button>
                <button type="button" class="admin-nav-btn" @click="logout" style="color:#FCA5A5;">
                    🚪 {{ lang === 'ar' ? 'تسجيل الخروج' : 'Sign Out' }}
                </button>
            </div>
        </aside>

        <main class="admin-main">
            <div class="kpi-grid">
                <div class="kpi-card">
                    <span style="font-size:0.82rem; color:var(--ink-500);">{{ lang === 'ar' ? 'إجمالي الحجوزات' : 'Total Appointments' }}</span>
                    <strong style="display:block; font-size:1.85rem; color:var(--teal-900);">{{ overview.stats.total_appointments }}</strong>
                </div>
                <div class="kpi-card">
                    <span style="font-size:0.82rem; color:var(--ink-500);">{{ lang === 'ar' ? 'حجوزات بانتظار التأكيد' : 'Pending Bookings' }}</span>
                    <strong style="display:block; font-size:1.85rem; color:var(--warning);">{{ overview.stats.pending_appointments }}</strong>
                </div>
                <div class="kpi-card">
                    <span style="font-size:0.82rem; color:var(--ink-500);">{{ lang === 'ar' ? 'طلبات الكشف الأونلاين' : 'Online X-Ray Cases' }}</span>
                    <strong style="display:block; font-size:1.85rem; color:var(--gold-600);">{{ overview.stats.total_consultations }}</strong>
                </div>
                <div class="kpi-card">
                    <span style="font-size:0.82rem; color:var(--ink-500);">{{ lang === 'ar' ? 'الفروع النشطة' : 'Active Branches' }}</span>
                    <strong style="display:block; font-size:1.85rem; color:var(--success);">{{ overview.stats.active_branches }}</strong>
                </div>
            </div>

            <!-- Appointments Tab -->
            <div v-if="tab === 'appointments'">
                <h2 style="font-size:1.35rem; color:var(--teal-900); margin-bottom:1rem;">{{ lang === 'ar' ? 'إدارة حجوزات الفروع' : 'Multi-Branch Appointments' }}</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>{{ lang === 'ar' ? 'المريض' : 'Patient' }}</th>
                            <th>{{ lang === 'ar' ? 'الفرع' : 'Branch' }}</th>
                            <th>{{ lang === 'ar' ? 'الموعد' : 'Date & Time' }}</th>
                            <th>{{ lang === 'ar' ? 'الحالة' : 'Status' }}</th>
                            <th>{{ lang === 'ar' ? 'تحديث الحالة' : 'Action' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="appt in overview.appointments" :key="appt.id">
                            <td><strong>{{ appt.booking_code }}</strong></td>
                            <td>
                                <div>{{ appt.patient_name }}</div>
                                <small style="color:var(--ink-500);">{{ appt.patient_phone }}</small>
                            </td>
                            <td>{{ appt.branch?.name_ar || '—' }}</td>
                            <td>{{ appt.appointment_date }} • {{ appt.time_slot }}</td>
                            <td><span class="status-pill" :class="`status-pill--${appt.status}`">{{ appt.status }}</span></td>
                            <td>
                                <select :value="appt.status" class="form-control" style="padding:0.4rem 0.6rem; font-size:0.82rem;" @change="changeApptStatus(appt, $event.target.value)">
                                    <option value="pending">pending</option>
                                    <option value="confirmed">confirmed</option>
                                    <option value="completed">completed</option>
                                    <option value="cancelled">cancelled</option>
                                </select>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Online X-Ray Consultations Tab -->
            <div v-if="tab === 'consultations'">
                <h2 style="font-size:1.35rem; color:var(--teal-900); margin-bottom:1rem;">{{ lang === 'ar' ? 'طلبات الكشف الأونلاين والأشعة' : 'Online X-Ray Screenings' }}</h2>
                <div style="display:flex; flex-direction:column; gap:1rem;">
                    <div v-for="c in overview.consultations" :key="c.id" class="card">
                        <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:0.75rem; margin-bottom:0.85rem;">
                            <div>
                                <strong style="color:var(--teal-900);">{{ c.reference_code }} — {{ c.patient_name }}</strong>
                                <div style="font-size:0.85rem; color:var(--ink-500);">{{ c.patient_phone }} • {{ c.concern_type }}</div>
                            </div>
                            <span class="status-pill" :class="`status-pill--${c.status}`">{{ c.status }}</span>
                        </div>
                        <p v-if="c.patient_notes" style="font-size:0.9rem; margin-bottom:0.9rem; color:var(--ink-700);">{{ c.patient_notes }}</p>
                        <div v-if="c.xray_image_path" style="margin-bottom:0.9rem;">
                            <a :href="c.xray_image_path" target="_blank" class="btn btn--outline btn--sm">🩻 {{ lang === 'ar' ? 'فتح صورة الأشعة المرفوعة' : 'View Uploaded X-Ray' }}</a>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label class="form-label">{{ lang === 'ar' ? 'الحالة' : 'Status' }}</label>
                                <select v-model="c.status" class="form-control">
                                    <option value="new">new</option>
                                    <option value="under_review">under_review</option>
                                    <option value="plan_ready">plan_ready</option>
                                    <option value="booked">booked</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label class="form-label">{{ lang === 'ar' ? 'التكلفة التقديرية' : 'Estimated Cost Range' }}</label>
                                <input v-model="c.estimated_cost_range" type="text" class="form-control" placeholder="e.g. 16,500 - 20,000 EGP" />
                            </div>
                            <div class="form-group form-group--full">
                                <label class="form-label">{{ lang === 'ar' ? 'خطة العلاج المقترحة من الطبيب (تظهر للمريض بالكود)' : 'Doctor Plan Notes (Visible to Patient via Code)' }}</label>
                                <textarea v-model="c.doctor_plan_notes" rows="2" class="form-control"></textarea>
                            </div>
                            <div class="form-group form-group--full">
                                <button type="button" class="btn btn--primary btn--sm" @click="saveConsultation(c)">
                                    {{ lang === 'ar' ? 'حفظ الرد وتحديث الحالة' : 'Save Clinical Plan' }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Services Tab -->
            <div v-if="tab === 'services'">
                <h2 style="font-size:1.35rem; color:var(--teal-900); margin-bottom:1rem;">{{ lang === 'ar' ? 'الخدمات المسجلة في MySQL' : 'Clinic Services' }}</h2>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>{{ lang === 'ar' ? 'الخدمة (عربي)' : 'Service (AR)' }}</th>
                            <th>Service (EN)</th>
                            <th>{{ lang === 'ar' ? 'المدة' : 'Duration' }}</th>
                            <th>{{ lang === 'ar' ? 'يبدأ من' : 'Starting Price' }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="s in overview.services" :key="s.id">
                            <td><strong>{{ s.name_ar }}</strong></td>
                            <td>{{ s.name_en }}</td>
                            <td>{{ s.duration_ar }}</td>
                            <td>{{ s.starting_price_egp ? `${s.starting_price_egp.toLocaleString()} EGP` : '—' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import { api } from '../api';

defineProps({
    lang: { type: String, required: true },
});

defineEmits(['exit-admin']);

const authed = ref(false);
const email = ref('');
const password = ref('');
const loggingIn = ref(false);
const loginError = ref('');
const tab = ref('appointments');

const overview = reactive({
    stats: { total_appointments: 0, pending_appointments: 0, total_consultations: 0, active_branches: 3 },
    appointments: [],
    consultations: [],
    services: [],
});

async function loadOverview() {
    const data = await api.adminOverview();
    Object.assign(overview, data);
    authed.value = true;
}

async function login() {
    loggingIn.value = true;
    loginError.value = '';
    try {
        await api.adminLogin(email.value, password.value);
        await loadOverview();
    } catch (err) {
        loginError.value = err.message || 'Login failed (ensure Laravel API is running).';
    } finally {
        loggingIn.value = false;
    }
}

async function changeApptStatus(appt, status) {
    const res = await api.adminUpdateAppointment(appt.id, { status });
    appt.status = res.appointment.status;
}

async function saveConsultation(c) {
    await api.adminUpdateConsultation(c.id, {
        status: c.status,
        doctor_plan_notes: c.doctor_plan_notes,
        estimated_cost_range: c.estimated_cost_range,
    });
    alert('Saved successfully!');
}

async function logout() {
    await api.adminLogout();
    authed.value = false;
}

onMounted(async () => {
    if (localStorage.getItem('hayat_admin_token')) {
        try {
            await loadOverview();
        } catch {
            localStorage.removeItem('hayat_admin_token');
        }
    }
});
</script>
