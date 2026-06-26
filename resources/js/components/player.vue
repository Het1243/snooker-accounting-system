<template>
    <div class="player-root">
        <!-- Ambient BG -->
        <div class="ambient-layer">
            <div class="p-orb p-orb-1"></div>
            <div class="p-orb p-orb-2"></div>
            <div class="grid-mesh"></div>
        </div>

        <!-- ─── NAV BAR ───────────────────────────────────── -->
        <header class="topbar">
            <div class="topbar-brand">
                <div class="topbar-ball">🎱</div>
                <div class="topbar-titles">
                    <span class="topbar-label">SNOOKER CLUB</span>
                    <h2 class="topbar-welcome">
                        Welcome back,
                        <span class="name-glow">{{ playerName || "—" }}</span>
                    </h2>
                </div>
            </div>
            <button @click="logout" class="btn-logout">
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"
                    />
                </svg>
                Sign Out
            </button>
        </header>

        <!-- Error Banner -->
        <transition name="fade-down">
            <div v-if="message" class="error-strip">
                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    class="strip-icon"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"
                    />
                </svg>
                {{ message }}
            </div>
        </transition>

        <main class="player-body">
            <!-- ─── KPI CARDS ──────────────────────────────── -->
            <section class="kpi-row">
                <div class="kpi-card kpi-due">
                    <div class="kpi-inner">
                        <div class="kpi-icon-wrap due-icon-wrap">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </div>
                        <div class="kpi-data">
                            <span class="kpi-label">Outstanding Due</span>
                            <span class="kpi-value kpi-value-red"
                                >₹{{ outstandingDue }}</span
                            >
                        </div>
                    </div>
                    <div class="kpi-bar kpi-bar-red"></div>
                </div>

                <div class="kpi-card kpi-frames">
                    <div class="kpi-inner">
                        <div class="kpi-icon-wrap frames-icon-wrap">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 01-.982-3.172M9.497 14.25a7.454 7.454 0 00.981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 007.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 002.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 012.916.52 6.003 6.003 0 01-5.395 4.972m0 0a6.726 6.726 0 01-2.749 1.35m0 0a6.772 6.772 0 01-3.044 0"
                                />
                            </svg>
                        </div>
                        <div class="kpi-data">
                            <span class="kpi-label">Total Frames Played</span>
                            <span class="kpi-value kpi-value-green">{{
                                totalFrames
                            }}</span>
                        </div>
                    </div>
                    <div class="kpi-bar kpi-bar-green"></div>
                </div>
            </section>

            <!-- ─── MAIN GRID ──────────────────────────────── -->
            <div class="player-grid">
                <!-- Left: Tables -->
                <div class="tables-col">
                    <!-- Frames History -->
                    <div class="glass-card">
                        <div class="card-header-row">
                            <div class="card-title-group">
                                <span class="card-pill green-pill">🎱</span>
                                <h3 class="card-title">Gameplay History</h3>
                            </div>
                            <span class="card-badge"
                                >{{ framesHistory.length }} entries</span
                            >
                        </div>

                        <div class="table-scroll">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Date & Time</th>
                                        <th>Table</th>
                                        <th>Frames</th>
                                        <th class="right-align">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="frame in framesHistory"
                                        :key="frame.id"
                                        class="data-row"
                                    >
                                        <td class="date-cell">
                                            {{ formatDate(frame.created_at) }}
                                        </td>
                                        <td>
                                            <span class="table-chip">{{
                                                frame.table_name
                                            }}</span>
                                        </td>
                                        <td class="frames-cell">
                                            {{ frame.frames_count }} fr.
                                        </td>
                                        <td class="right-align amount-cell">
                                            ₹{{ frame.amount }}
                                        </td>
                                    </tr>
                                    <tr v-if="framesHistory.length === 0">
                                        <td colspan="4" class="empty-row">
                                            <div class="empty-state">
                                                <span class="empty-icon"
                                                    >🎱</span
                                                >
                                                <span
                                                    >No frames played yet</span
                                                >
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Payments History -->
                    <div class="glass-card">
                        <div class="card-header-row">
                            <div class="card-title-group">
                                <span class="card-pill blue-pill">💰</span>
                                <h3 class="card-title">Payment Logs</h3>
                            </div>
                            <span class="card-badge"
                                >{{ paymentsHistory.length }} records</span
                            >
                        </div>

                        <div class="table-scroll">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Payment Date</th>
                                        <th>Mode</th>
                                        <th class="right-align">Amount Paid</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="pay in paymentsHistory"
                                        :key="pay.id"
                                        class="data-row"
                                    >
                                        <td class="date-cell">
                                            {{ formatDate(pay.created_at) }}
                                        </td>
                                        <td>
                                            <span class="mode-chip">{{
                                                pay.payment_mode || "Cash"
                                            }}</span>
                                        </td>
                                        <td class="right-align paid-cell">
                                            ₹{{ pay.amount_paid }}
                                        </td>
                                    </tr>
                                    <tr v-if="paymentsHistory.length === 0">
                                        <td colspan="3" class="empty-row">
                                            <div class="empty-state">
                                                <span class="empty-icon"
                                                    >💰</span
                                                >
                                                <span
                                                    >No payments recorded
                                                    yet</span
                                                >
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Right: Change Password -->
                <aside class="sidebar-col">
                    <div class="glass-card sidebar-card">
                        <div class="card-header-row">
                            <div class="card-title-group">
                                <span class="card-pill amber-pill">⚙️</span>
                                <h3 class="card-title">Change Password</h3>
                            </div>
                        </div>
                        <p class="sidebar-hint">
                            Update your login credentials securely.
                        </p>
                        <div class="sidebar-divider"></div>

                        <form
                            @submit.prevent="updatePassword"
                            class="pass-form"
                        >
                            <div class="field-grp">
                                <label class="field-lbl"
                                    >New Secure Password</label
                                >
                                <div
                                    class="inp-wrap"
                                    :class="{ focused: passFocused }"
                                >
                                    <svg
                                        class="inp-icon"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"
                                        />
                                    </svg>
                                    <input
                                        v-model="newPassword"
                                        type="password"
                                        placeholder="Enter new password"
                                        required
                                        @focus="passFocused = true"
                                        @blur="passFocused = false"
                                    />
                                </div>
                            </div>
                            <button type="submit" class="btn-update">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    class="btn-ic"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"
                                    />
                                </svg>
                                Update Password
                            </button>
                        </form>

                        <!-- Status Card -->
                        <div
                            class="status-card"
                            :class="
                                outstandingDue > 0
                                    ? 'status-due'
                                    : 'status-clear'
                            "
                        >
                            <div
                                class="status-dot"
                                :class="
                                    outstandingDue > 0 ? 'dot-red' : 'dot-green'
                                "
                            ></div>
                            <div class="status-text">
                                <span class="status-title">Account Status</span>
                                <span
                                    class="status-val"
                                    v-if="outstandingDue > 0"
                                    >₹{{ outstandingDue }} pending due</span
                                >
                                <span class="status-val" v-else
                                    >All clear — no dues!</span
                                >
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </main>
    </div>
</template>

<script>
import axios from "axios";

export default {
    data() {
        return {
            playerName: "",
            outstandingDue: 0,
            totalFrames: 0,
            framesHistory: [],
            paymentsHistory: [],
            newPassword: "",
            message: "",
            passFocused: false,
        };
    },
    mounted() {
        const loggedInEmail = localStorage.getItem("user_email");
        if (loggedInEmail) {
            this.fetchDashboardData(loggedInEmail);
        } else {
            this.message = "Session missing. Please login again.";
        }
    },
    methods: {
        async fetchDashboardData(email) {
            try {
                const response = await axios.get(
                    `/api/player/dashboard/${email}`,
                );
                if (response.data) {
                    const resData = response.data;
                    this.playerName = resData.player_name;
                    this.totalFrames = resData.total_frames;
                    this.outstandingDue = resData.outstanding_due;
                    this.framesHistory = resData.frames_log;
                    this.paymentsHistory = resData.payments_log;
                }
            } catch (err) {
                console.error("Dashboard fetch error:", err);
            }
        },
        async updatePassword() {
            try {
                const loggedInEmail = localStorage.getItem("user_email");
                const response = await axios.post(
                    "/api/player/update-password",
                    {
                        email: loggedInEmail,
                        password: this.newPassword,
                    },
                );
                if (response.data.success) {
                    alert("Password successfully updated!");
                    this.newPassword = "";
                }
            } catch (err) {
                alert("Error changing password.");
            }
        },
        logout() {
            localStorage.clear();
            window.location.href = "/";
        },
        formatDate(dateStr) {
            if (!dateStr) return "";
            const date = new Date(dateStr);
            return date.toLocaleDateString("en-US", {
                weekday: "short",
                month: "short",
                day: "numeric",
                hour: "2-digit",
                minute: "2-digit",
            });
        },
    },
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap");

*,
*::before,
*::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

/* ─── ROOT ──────────────────────────────────────────────── */
.player-root {
    font-family: "Plus Jakarta Sans", sans-serif;
    min-height: 100vh;
    background: #030d07;
    color: #e2e8f0;
    position: relative;
    overflow-x: hidden;
}

/* ─── AMBIENT ───────────────────────────────────────────── */
.ambient-layer {
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: 0;
}
.p-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(100px);
    opacity: 0.2;
}
.p-orb-1 {
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, #10b981, transparent 70%);
    top: -150px;
    right: -150px;
}
.p-orb-2 {
    width: 350px;
    height: 350px;
    background: radial-gradient(circle, #064e3b, transparent 70%);
    bottom: -100px;
    left: -100px;
}
.grid-mesh {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(16, 185, 129, 0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(16, 185, 129, 0.03) 1px, transparent 1px);
    background-size: 56px 56px;
}

/* ─── TOPBAR ────────────────────────────────────────────── */
.topbar {
    position: relative;
    z-index: 10;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0 28px;
    height: 68px;
    background: rgba(3, 15, 8, 0.85);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(16, 185, 129, 0.12);
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.4);
}
.topbar-brand {
    display: flex;
    align-items: center;
    gap: 14px;
}
.topbar-ball {
    font-size: 28px;
    filter: drop-shadow(0 0 10px rgba(16, 185, 129, 0.5));
}
.topbar-label {
    display: block;
    font-size: 10px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #6ee7b7;
    font-weight: 600;
    line-height: 1;
    margin-bottom: 2px;
}
.topbar-welcome {
    font-size: 17px;
    font-weight: 700;
    color: #f0fdf4;
    line-height: 1.2;
}
.name-glow {
    color: #10b981;
    text-shadow: 0 0 16px rgba(16, 185, 129, 0.5);
}
.btn-logout {
    display: flex;
    align-items: center;
    gap: 7px;
    background: rgba(239, 68, 68, 0.1);
    border: 1px solid rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    padding: 9px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    font-family: "Plus Jakarta Sans", sans-serif;
    cursor: pointer;
    transition: all 0.2s ease;
}
.btn-logout svg {
    width: 16px;
    height: 16px;
}
.btn-logout:hover {
    background: rgba(239, 68, 68, 0.2);
    border-color: rgba(239, 68, 68, 0.4);
    color: #ef4444;
    transform: translateY(-1px);
}

/* ─── ERROR STRIP ───────────────────────────────────────── */
.error-strip {
    position: relative;
    z-index: 10;
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 16px 28px 0;
    padding: 12px 16px;
    background: rgba(244, 63, 94, 0.08);
    border: 1px solid rgba(244, 63, 94, 0.2);
    border-radius: 10px;
    color: #fda4af;
    font-size: 13.5px;
    font-weight: 500;
}
.strip-icon {
    width: 18px;
    height: 18px;
    color: #f43f5e;
    flex-shrink: 0;
}

.fade-down-enter-active {
    transition: all 0.3s ease;
}
.fade-down-enter-from {
    opacity: 0;
    transform: translateY(-10px);
}

/* ─── BODY ──────────────────────────────────────────────── */
.player-body {
    position: relative;
    z-index: 5;
    padding: 28px;
    max-width: 1400px;
    margin: 0 auto;
}

/* ─── KPI CARDS ─────────────────────────────────────────── */
.kpi-row {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 28px;
}
.kpi-card {
    background: rgba(10, 25, 15, 0.7);
    backdrop-filter: blur(16px);
    border-radius: 14px;
    border: 1px solid rgba(255, 255, 255, 0.06);
    padding: 22px 24px 0;
    overflow: hidden;
    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.3);
}
.kpi-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, 0.5);
}
.kpi-inner {
    display: flex;
    align-items: center;
    gap: 16px;
    padding-bottom: 20px;
}
.kpi-icon-wrap {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.kpi-icon-wrap svg {
    width: 24px;
    height: 24px;
}
.due-icon-wrap {
    background: rgba(244, 63, 94, 0.12);
    color: #f43f5e;
}
.frames-icon-wrap {
    background: rgba(16, 185, 129, 0.12);
    color: #10b981;
}
.kpi-data {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.kpi-label {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #64748b;
    font-weight: 600;
}
.kpi-value {
    font-size: 32px;
    font-weight: 800;
    line-height: 1;
    letter-spacing: -1px;
}
.kpi-value-red {
    color: #f43f5e;
    text-shadow: 0 0 20px rgba(244, 63, 94, 0.3);
}
.kpi-value-green {
    color: #10b981;
    text-shadow: 0 0 20px rgba(16, 185, 129, 0.3);
}
.kpi-bar {
    height: 3px;
    border-radius: 0 0 14px 14px;
}
.kpi-bar-red {
    background: linear-gradient(90deg, #f43f5e, #be123c);
}
.kpi-bar-green {
    background: linear-gradient(90deg, #10b981, #059669);
}

/* ─── MAIN GRID ─────────────────────────────────────────── */
.player-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 24px;
    align-items: start;
}
.tables-col {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

/* ─── GLASS CARD ────────────────────────────────────────── */
.glass-card {
    background: rgba(10, 25, 15, 0.65);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(16, 185, 129, 0.1);
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.35);
    transition: box-shadow 0.25s ease;
}
.glass-card:hover {
    box-shadow: 0 8px 40px rgba(0, 0, 0, 0.5);
}
.card-header-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}
.card-title-group {
    display: flex;
    align-items: center;
    gap: 10px;
}
.card-pill {
    font-size: 16px;
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.green-pill {
    background: rgba(16, 185, 129, 0.12);
}
.blue-pill {
    background: rgba(56, 189, 248, 0.12);
}
.amber-pill {
    background: rgba(245, 158, 11, 0.12);
}
.card-title {
    font-size: 16px;
    font-weight: 700;
    color: #f0fdf4;
}
.card-badge {
    font-size: 11px;
    font-weight: 600;
    color: #6ee7b7;
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.15);
    padding: 4px 10px;
    border-radius: 20px;
    letter-spacing: 0.3px;
}

/* ─── DATA TABLE ────────────────────────────────────────── */
.table-scroll {
    overflow-x: auto;
    border-radius: 10px;
    border: 1px solid rgba(255, 255, 255, 0.05);
}
.data-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 400px;
}
.data-table thead tr {
    background: rgba(2, 12, 6, 0.8);
}
.data-table th {
    padding: 11px 14px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    color: #475569;
    border-bottom: 1px solid rgba(16, 185, 129, 0.08);
    white-space: nowrap;
}
.data-table td {
    padding: 13px 14px;
    font-size: 13.5px;
    color: #94a3b8;
    border-bottom: 1px solid rgba(255, 255, 255, 0.04);
    transition:
        background 0.15s ease,
        color 0.15s ease;
}
.data-row:hover td {
    background: rgba(16, 185, 129, 0.05);
    color: #cbd5e1;
}
.data-row:last-child td {
    border-bottom: none;
}
.right-align {
    text-align: right;
}
.date-cell {
    color: #64748b;
    font-size: 12.5px;
    white-space: nowrap;
}
.amount-cell {
    font-weight: 700;
    color: #f0fdf4;
    font-size: 14px;
}
.paid-cell {
    font-weight: 700;
    color: #10b981;
    font-size: 14px;
}
.frames-cell {
    color: #94a3b8;
    font-size: 13px;
}

.table-chip {
    display: inline-block;
    background: rgba(56, 189, 248, 0.1);
    border: 1px solid rgba(56, 189, 248, 0.2);
    color: #38bdf8;
    padding: 3px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}
.mode-chip {
    display: inline-block;
    background: rgba(99, 102, 241, 0.1);
    border: 1px solid rgba(99, 102, 241, 0.2);
    color: #a5b4fc;
    padding: 3px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
}

.empty-row {
    text-align: center;
    padding: 32px !important;
}
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: #334155;
    font-size: 13px;
}
.empty-icon {
    font-size: 28px;
    opacity: 0.4;
}

/* ─── SIDEBAR ───────────────────────────────────────────── */
.sidebar-col {
    position: sticky;
    top: 20px;
}
.sidebar-card {
    padding: 24px;
}
.sidebar-hint {
    font-size: 13px;
    color: #475569;
    margin-top: -10px;
    margin-bottom: 16px;
    line-height: 1.5;
}
.sidebar-divider {
    height: 1px;
    background: linear-gradient(90deg, rgba(16, 185, 129, 0.2), transparent);
    margin-bottom: 20px;
}

/* ─── PASS FORM ─────────────────────────────────────────── */
.pass-form {
    display: flex;
    flex-direction: column;
    gap: 14px;
}
.field-grp {
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.field-lbl {
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #a7f3d0;
}
.inp-wrap {
    display: flex;
    align-items: center;
    background: rgba(2, 12, 6, 0.6);
    border: 1px solid rgba(16, 185, 129, 0.12);
    border-radius: 9px;
    transition: all 0.2s ease;
}
.inp-wrap.focused {
    border-color: rgba(16, 185, 129, 0.4);
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
}
.inp-icon {
    width: 17px;
    height: 17px;
    margin-left: 12px;
    color: #34d399;
    flex-shrink: 0;
}
.inp-wrap input {
    flex: 1;
    padding: 11px 12px;
    background: transparent;
    border: none;
    outline: none;
    color: #f0fdf4;
    font-size: 14px;
    font-family: "Plus Jakarta Sans", sans-serif;
    font-weight: 500;
}
.inp-wrap input::placeholder {
    color: rgba(110, 231, 183, 0.25);
}
.btn-update {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #10b981, #059669);
    border: none;
    border-radius: 9px;
    color: white;
    font-size: 14px;
    font-weight: 700;
    font-family: "Plus Jakarta Sans", sans-serif;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 16px rgba(16, 185, 129, 0.25);
    margin-top: 4px;
}
.btn-ic {
    width: 16px;
    height: 16px;
}
.btn-update:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
}

/* ─── STATUS CARD ───────────────────────────────────────── */
.status-card {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 18px;
    padding: 14px 16px;
    border-radius: 10px;
    border: 1px solid;
}
.status-due {
    background: rgba(244, 63, 94, 0.06);
    border-color: rgba(244, 63, 94, 0.15);
}
.status-clear {
    background: rgba(16, 185, 129, 0.06);
    border-color: rgba(16, 185, 129, 0.15);
}
.status-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    flex-shrink: 0;
    animation: blink 2s ease-in-out infinite;
}
.dot-red {
    background: #f43f5e;
    box-shadow: 0 0 8px rgba(244, 63, 94, 0.6);
}
.dot-green {
    background: #10b981;
    box-shadow: 0 0 8px rgba(16, 185, 129, 0.6);
}
@keyframes blink {
    0%,
    100% {
        opacity: 1;
    }
    50% {
        opacity: 0.4;
    }
}
.status-text {
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.status-title {
    font-size: 10.5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #475569;
    font-weight: 600;
}
.status-val {
    font-size: 13px;
    font-weight: 600;
    color: #94a3b8;
}

/* ─── RESPONSIVE ────────────────────────────────────────── */
@media (max-width: 1100px) {
    .player-grid {
        grid-template-columns: 1fr;
    }
    .sidebar-col {
        position: static;
    }
}
@media (max-width: 768px) {
    .player-body {
        padding: 16px;
    }
    .topbar {
        padding: 0 16px;
        height: 60px;
    }
    .kpi-row {
        grid-template-columns: 1fr;
        gap: 14px;
    }
    .kpi-value {
        font-size: 26px;
    }
    .topbar-welcome {
        font-size: 14px;
    }
}
@media (max-width: 480px) {
    .topbar-label {
        display: none;
    }
    .topbar-ball {
        font-size: 22px;
    }
}
</style>
