<template>
    <div class="admin-root">
        <!-- Ambient background layers -->
        <div class="ambient-layer" aria-hidden="true">
            <div class="a-orb a-orb-1"></div>
            <div class="a-orb a-orb-2"></div>
            <div class="a-orb a-orb-3"></div>
            <div class="grid-mesh"></div>
        </div>

        <!-- ─── TOP NAV ──────────────────────────────────── -->
        <header class="admin-nav">
            <div class="nav-left">
                <div class="nav-brand">
                    <span class="nav-ball">🎱</span>
                    <div class="nav-titles">
                        <span class="nav-eyebrow">Management Console</span>
                        <h1 class="nav-heading">Snooker Club Admin</h1>
                    </div>
                </div>
                <button
                    @click="showRegisterModal = !showRegisterModal"
                    class="btn-add-player"
                    :class="{ active: showRegisterModal }"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.5"
                        class="nav-btn-icon"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 4.5v15m7.5-7.5h-15"
                        />
                    </svg>
                    New Player
                </button>
            </div>
            <button @click="logout" class="btn-nav-logout">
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
                Logout
            </button>
        </header>

        <div class="admin-body">
            <!-- ─── REGISTER PANEL ────────────────────────── -->
            <transition name="panel-slide">
                <div v-if="showRegisterModal" class="register-panel">
                    <div class="panel-header">
                        <div class="panel-title-row">
                            <span class="panel-dot"></span>
                            <h3 class="panel-title">Register New Player</h3>
                        </div>
                        <button
                            class="panel-close"
                            @click="showRegisterModal = false"
                        >
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 18L18 6M6 6l12 12"
                                />
                            </svg>
                        </button>
                    </div>

                    <form @submit.prevent="registerPlayer" class="reg-form">
                        <div class="reg-fields">
                            <div class="field-grp">
                                <label class="field-lbl">
                                    <span class="lbl-dot"></span>Player Full
                                    Name
                                </label>
                                <div
                                    class="inp-wrap"
                                    :class="{ focused: nameFocused }"
                                >
                                    <svg
                                        class="inp-ico"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0"
                                        />
                                    </svg>
                                    <input
                                        v-model="playerForm.name"
                                        type="text"
                                        placeholder="Enter player's full name"
                                        required
                                        @focus="nameFocused = true"
                                        @blur="nameFocused = false"
                                    />
                                </div>
                            </div>
                            <div class="field-grp">
                                <label class="field-lbl">
                                    <span class="lbl-dot"></span>Mobile Number
                                    (10 digits)
                                </label>
                                <div
                                    class="inp-wrap"
                                    :class="{ focused: mobFocused }"
                                >
                                    <svg
                                        class="inp-ico"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 15h3"
                                        />
                                    </svg>
                                    <input
                                        v-model="playerForm.mobile"
                                        type="text"
                                        pattern="[0-9]{10}"
                                        title="Please enter exactly 10 digits mobile number"
                                        placeholder="10-digit number"
                                        required
                                        @focus="mobFocused = true"
                                        @blur="mobFocused = false"
                                    />
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn-save-player">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2.5"
                                class="btn-ico"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M4.5 12.75l6 6 9-13.5"
                                />
                            </svg>
                            Save Player
                        </button>
                    </form>

                    <!-- Success Result -->
                    <transition name="fade-up">
                        <div v-if="lastRegisteredPlayer" class="reg-success">
                            <div class="success-icon-wrap">✅</div>
                            <p class="success-msg">{{ playerMessage }}</p>
                            <button
                                @click="sendWelcomeWhatsApp"
                                class="btn-whatsapp"
                            >
                                <svg
                                    class="wa-ico"
                                    viewBox="0 0 24 24"
                                    fill="currentColor"
                                >
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"
                                    />
                                </svg>
                                Send Welcome on WhatsApp
                            </button>
                        </div>
                    </transition>
                </div>
            </transition>

            <!-- ─── GRAND TOTAL KPI ────────────────────────── -->
            <div class="grand-kpi">
                <div class="grand-kpi-left">
                    <div class="grand-icon-wrap">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"
                            />
                        </svg>
                    </div>
                    <div>
                        <span class="grand-label"
                            >Club's Total Outstanding Due</span
                        >
                        <div class="grand-amount">
                            {{ formatCurrency(grandTotalOutstanding) }}
                        </div>
                    </div>
                </div>
                <div class="grand-kpi-pulse">
                    <div class="pulse-ring"></div>
                    <div class="pulse-dot"></div>
                </div>
            </div>

            <!-- ─── MAIN COLUMNS ──────────────────────────── -->
            <div class="admin-columns">
                <!-- LEFT: Forms -->
                <div class="forms-col">
                    <!-- ── Frame Entry Card ─────────────────── -->
                    <div class="glass-card">
                        <div class="card-section-head">
                            <div class="section-label blue-label">
                                <span class="section-emoji">📋</span>
                                Log New Snooker Entry
                            </div>
                        </div>
                        <div class="card-divider"></div>

                        <form @submit.prevent="addFrame" class="entry-form">
                            <!-- Player Select -->
                            <div class="field-grp">
                                <label class="field-lbl"
                                    ><span class="lbl-dot"></span>Select
                                    Registered Player</label
                                >
                                <div class="select-wrap">
                                    <select
                                        v-model="frameForm.user_id"
                                        @change="updateSelectedPlayerPhone"
                                        required
                                    >
                                        <option value="" disabled>
                                            — Choose Player —
                                        </option>
                                        <option
                                            v-for="player in playersList"
                                            :key="player.id"
                                            :value="player.id"
                                        >
                                            {{ player.name }}
                                        </option>
                                    </select>
                                    <svg
                                        class="select-chevron"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M19.5 8.25l-7.5 7.5-7.5-7.5"
                                        />
                                    </svg>
                                </div>
                            </div>

                            <!-- Table Select -->
                            <div class="field-grp">
                                <label class="field-lbl"
                                    ><span class="lbl-dot"></span>Select Snooker
                                    Table</label
                                >
                                <div class="select-wrap">
                                    <select
                                        v-model="frameForm.table_name"
                                        @change="handleTableChange"
                                        required
                                    >
                                        <option value="" disabled>
                                            — Choose Table —
                                        </option>
                                        <option value="Table 1">
                                            Table 1 (Normal)
                                        </option>
                                        <option value="Table 2">
                                            Table 2 (Normal)
                                        </option>
                                        <option value="Table 3">
                                            Table 3 (Normal)
                                        </option>
                                        <option value="Table 4">
                                            Table 4 (Normal)
                                        </option>
                                        <option value="Table 5">
                                            Table 5 (Normal)
                                        </option>
                                        <option value="Table 6">
                                            Table 6 (Normal)
                                        </option>
                                        <option value="Table 7">
                                            Table 7 (Normal)
                                        </option>
                                        <option value="Table 8">
                                            Table 8 (Normal)
                                        </option>
                                        <option value="Hay Ball">
                                            🎱 Hay Ball (Premium)
                                        </option>
                                    </select>
                                    <svg
                                        class="select-chevron"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M19.5 8.25l-7.5 7.5-7.5-7.5"
                                        />
                                    </svg>
                                </div>
                            </div>

                            <!-- Rate + Frames Row -->
                            <div class="two-col-row">
                                <div class="field-grp">
                                    <label class="field-lbl"
                                        ><span class="lbl-dot"></span>Rate /
                                        Frame (₹)</label
                                    >
                                    <div class="inp-wrap">
                                        <svg
                                            class="inp-ico"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M15 8.25H9m6 3H9m3 6l-3-3h1.5a3 3 0 100-6M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                            />
                                        </svg>
                                        <input
                                            v-model="tableRate"
                                            type="number"
                                            @input="calculateTotal"
                                            required
                                        />
                                    </div>
                                </div>
                                <div class="field-grp">
                                    <label class="field-lbl"
                                        ><span class="lbl-dot"></span>Frames
                                        Played</label
                                    >
                                    <div class="inp-wrap">
                                        <svg
                                            class="inp-ico"
                                            viewBox="0 0 24 24"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="1.5"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                d="M6.429 9.75L2.25 12l4.179 2.25m0-4.5l5.571 3 5.571-3m-11.142 0L2.25 7.5 12 2.25l9.75 5.25-4.179 2.25m0 0L21.75 12l-4.179 2.25m0 0l4.179 2.25L12 21.75 2.25 16.5l4.179-2.25m11.142 0l-5.571 3-5.571-3"
                                            />
                                        </svg>
                                        <input
                                            v-model="frameForm.frames_count"
                                            type="number"
                                            min="1"
                                            @input="calculateTotal"
                                            required
                                        />
                                    </div>
                                </div>
                            </div>

                            <!-- Calculated Bill Display -->
                            <div class="bill-display">
                                <span class="bill-label"
                                    >Calculated Total Bill</span
                                >
                                <span class="bill-amount"
                                    >₹{{ frameForm.amount }}</span
                                >
                            </div>

                            <!-- Payment Section -->
                            <div class="payment-section">
                                <div class="payment-header">
                                    <svg
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        class="pay-ico"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"
                                        />
                                    </svg>
                                    <h4 class="payment-title">
                                        Instant Payment Settlement
                                    </h4>
                                </div>
                                <div class="two-col-row">
                                    <div class="field-grp">
                                        <label class="field-lbl"
                                            ><span class="lbl-dot"></span>Amount
                                            Paid Now (₹)</label
                                        >
                                        <div class="inp-wrap">
                                            <svg
                                                class="inp-ico"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.5"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                                />
                                            </svg>
                                            <input
                                                v-model="frameForm.amount_paid"
                                                type="number"
                                                placeholder="0 if credit"
                                            />
                                        </div>
                                    </div>
                                    <div class="field-grp">
                                        <label class="field-lbl"
                                            ><span class="lbl-dot"></span
                                            >Payment Mode</label
                                        >
                                        <div class="select-wrap">
                                            <select
                                                v-model="frameForm.payment_mode"
                                            >
                                                <option value="Cash">
                                                    💵 Cash
                                                </option>
                                                <option value="Online">
                                                    📱 UPI / Online
                                                </option>
                                            </select>
                                            <svg
                                                class="select-chevron"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2.5"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M19.5 8.25l-7.5 7.5-7.5-7.5"
                                                />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn-submit-frame">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                                    class="btn-ico"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"
                                    />
                                </svg>
                                Submit & Sync Ledger
                            </button>
                        </form>

                        <!-- Post-submit WhatsApp block -->
                        <transition name="fade-up">
                            <div v-if="lastSubmittedData" class="success-block">
                                <div class="success-check">🚀</div>
                                <p class="success-text">
                                    Entry saved successfully!
                                </p>
                                <button
                                    @click="sendWhatsAppAlert"
                                    class="btn-whatsapp"
                                >
                                    <svg
                                        class="wa-ico"
                                        viewBox="0 0 24 24"
                                        fill="currentColor"
                                    >
                                        <path
                                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"
                                        />
                                    </svg>
                                    Share Receipt on WhatsApp
                                </button>
                            </div>
                        </transition>

                        <!-- Frame Message -->
                        <transition name="fade-up">
                            <div v-if="frameMessage" class="frame-msg">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    class="msg-ico"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                {{ frameMessage }}
                            </div>
                        </transition>
                    </div>

                    <!-- ── Admin Credentials Card ──────────── -->
                    <div class="glass-card">
                        <div class="card-section-head">
                            <div class="section-label amber-label">
                                <span class="section-emoji">⚙️</span>
                                Edit Admin Credentials
                            </div>
                        </div>
                        <div class="card-divider"></div>

                        <form
                            @submit.prevent="changeAdminCredentials"
                            class="cred-form"
                        >
                            <div class="field-grp">
                                <label class="field-lbl"
                                    ><span class="lbl-dot amber-dot"></span>New
                                    Admin Email</label
                                >
                                <div
                                    class="inp-wrap inp-amber"
                                    :class="{ focused: emailFocused }"
                                >
                                    <svg
                                        class="inp-ico"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"
                                        />
                                    </svg>
                                    <input
                                        v-model="adminUpdateForm.new_email"
                                        type="email"
                                        placeholder="Enter new admin email"
                                        required
                                        @focus="emailFocused = true"
                                        @blur="emailFocused = false"
                                    />
                                </div>
                            </div>
                            <div class="field-grp">
                                <label class="field-lbl"
                                    ><span class="lbl-dot amber-dot"></span>New
                                    Password
                                    <span class="optional-tag"
                                        >(blank = keep existing)</span
                                    ></label
                                >
                                <div
                                    class="inp-wrap inp-amber"
                                    :class="{ focused: credPassFocused }"
                                >
                                    <svg
                                        class="inp-ico"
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
                                        v-model="adminUpdateForm.new_password"
                                        type="password"
                                        placeholder="Min 6 characters"
                                        @focus="credPassFocused = true"
                                        @blur="credPassFocused = false"
                                    />
                                </div>
                            </div>
                            <button type="submit" class="btn-save-creds">
                                <svg
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.5"
                                    class="btn-ico"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"
                                    />
                                </svg>
                                Save New Credentials
                            </button>
                        </form>
                    </div>
                </div>

                <!-- RIGHT: Ledger Table -->
                <div class="ledger-col">
                    <div class="glass-card ledger-card">
                        <div class="card-section-head">
                            <div class="section-label red-label">
                                <span class="section-emoji">📊</span>
                                Players Ledger & Dues
                            </div>
                            <div class="ledger-meta">
                                <span class="ledger-count"
                                    >{{ playersList.length }} players</span
                                >
                                <div class="live-dot-wrap">
                                    <span class="live-ring"></span>
                                    <span class="live-core"></span>
                                    <span class="live-label">LIVE</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-divider"></div>

                        <div class="ledger-scroll">
                            <table class="ledger-table">
                                <thead>
                                    <tr>
                                        <th class="th-num">#</th>
                                        <th>Player Name</th>
                                        <th class="right-align">
                                            Outstanding Due
                                        </th>
                                        <th class="center-align">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(player, index) in playersList"
                                        :key="player.id"
                                        class="ledger-row"
                                        :class="{
                                            'row-due':
                                                player.outstanding_due > 0,
                                        }"
                                    >
                                        <td class="td-num">{{ index + 1 }}</td>
                                        <td>
                                            <div class="player-name-cell">
                                                <div
                                                    class="player-avatar"
                                                    :style="{
                                                        background: avatarColor(
                                                            player.name,
                                                        ),
                                                    }"
                                                >
                                                    {{
                                                        player.name
                                                            .charAt(0)
                                                            .toUpperCase()
                                                    }}
                                                </div>
                                                <span class="player-name">{{
                                                    player.name
                                                }}</span>
                                            </div>
                                        </td>
                                        <td class="right-align">
                                            <span
                                                class="due-badge"
                                                :class="
                                                    player.outstanding_due > 0
                                                        ? 'due-red'
                                                        : 'due-green'
                                                "
                                            >
                                                {{
                                                    formatCurrency(
                                                        player.outstanding_due,
                                                    )
                                                }}
                                            </span>
                                        </td>
                                        <td class="center-align">
                                            <button
                                                v-if="
                                                    player.outstanding_due > 0
                                                "
                                                @click="
                                                    sendWhatsAppReminder(player)
                                                "
                                                class="btn-remind"
                                            >
                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2.5"
                                                    class="remind-ico"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"
                                                    />
                                                </svg>
                                                Remind
                                            </button>
                                            <span v-else class="clear-badge">
                                                <svg
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2.5"
                                                    class="clear-ico"
                                                >
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        d="M4.5 12.75l6 6 9-13.5"
                                                    />
                                                </svg>
                                                Clear
                                            </span>
                                        </td>
                                    </tr>
                                    <tr v-if="playersList.length === 0">
                                        <td colspan="4" class="empty-ledger">
                                            <div class="empty-state">
                                                <span class="empty-icon"
                                                    >📋</span
                                                >
                                                <span
                                                    >No registered players
                                                    found</span
                                                >
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    data() {
        return {
            showRegisterModal: false,
            tableRate: 150,
            playersList: [],
            grandTotalOutstanding: 0,
            playerMessage: "",
            frameMessage: "",
            selectedPlayerPhone: "",
            selectedPlayerName: "",
            lastSubmittedData: null,
            lastRegisteredPlayer: null,
            playerForm: { name: "", mobile: "" },
            frameForm: {
                user_id: "",
                table_name: "",
                frames_count: 1,
                amount: 150,
                amount_paid: 0,
                payment_mode: "Cash",
            },
            adminUpdateForm: {
                new_email: localStorage.getItem("user_email") || "",
                new_password: "",
            },
            // UI state
            nameFocused: false,
            mobFocused: false,
            emailFocused: false,
            credPassFocused: false,
        };
    },
    mounted() {
        this.fetchPlayersData();
    },
    methods: {
        async fetchPlayersData() {
            try {
                const response = await axios.get("/api/players");
                if (response.data) {
                    this.playersList = response.data.players;
                    this.grandTotalOutstanding =
                        response.data.grand_total_outstanding;
                }
            } catch (err) {
                console.error("Error loading ledger matrix:", err);
            }
        },
        updateSelectedPlayerPhone() {
            const current = this.playersList.find(
                (p) => p.id === this.frameForm.user_id,
            );
            if (current) {
                this.selectedPlayerName = current.name;
                this.selectedPlayerPhone = current.phone;
            }
        },
        handleTableChange() {
            if (this.frameForm.table_name === "Hay Ball") {
                this.tableRate = 250;
            } else {
                this.tableRate = 150;
            }
            this.calculateTotal();
        },
        calculateTotal() {
            this.frameForm.amount =
                this.tableRate * this.frameForm.frames_count;
        },
        async registerPlayer() {
            try {
                const currentRegPhone = this.playerForm.mobile;
                const currentRegName = this.playerForm.name;
                const response = await axios.post(
                    "/api/player/register",
                    this.playerForm,
                );
                if (response.data.success) {
                    this.playerMessage = `✅ Player Saved Successfully!\n🔑 Username: ${response.data.login_id}\n🔒 Password: ${currentRegPhone}`;
                    this.lastRegisteredPlayer = {
                        name: currentRegName,
                        phone: currentRegPhone,
                        loginId: response.data.login_id,
                    };
                    this.playerForm = { name: "", mobile: "" };
                    this.fetchPlayersData();
                }
            } catch (err) {
                this.playerMessage = "❌ Error: Registration failed.";
            }
        },
        sendWelcomeWhatsApp() {
            if (!this.lastRegisteredPlayer) return;
            const rp = this.lastRegisteredPlayer;
            const welcomeText = `*👋 Welcome to the Snooker Club!* %0A%0AHi *${rp.name}*, your profile has been created.%0A🔑 *Username:* ${rp.loginId}%0A🔒 *Password:* ${rp.phone}%0A%0ALet's play! 🎱✨`;
            let formattedPhone = rp.phone;
            if (!formattedPhone.startsWith("91")) {
                formattedPhone = "91" + formattedPhone;
            }
            window.open(
                `https://api.whatsapp.com/send?phone=${formattedPhone}&text=${welcomeText}`,
                "_blank",
            );
            this.lastRegisteredPlayer = null;
        },
        async addFrame() {
            try {
                this.updateSelectedPlayerPhone();
                const response = await axios.post(
                    "/api/frames/store",
                    this.frameForm,
                );
                if (response.data.success) {
                    this.frameMessage = "🚀 Entry successfully submitted!";
                    this.lastSubmittedData = {
                        playerName: this.selectedPlayerName,
                        tableName: this.frameForm.table_name,
                        framesCount: this.frameForm.frames_count,
                        totalBill: this.frameForm.amount,
                        paidNow: this.frameForm.amount_paid || 0,
                        mode: this.frameForm.payment_mode,
                        phone: this.selectedPlayerPhone,
                    };
                    this.frameForm.frames_count = 1;
                    this.frameForm.amount_paid = 0;
                    this.calculateTotal();
                    this.fetchPlayersData();
                }
            } catch (err) {
                this.frameMessage = "❌ Error saving entry.";
            }
        },
        sendWhatsAppAlert() {
            if (!this.lastSubmittedData) return;
            const d = this.lastSubmittedData;
            const messageText = `*🎱 SNOOKER CLUB RECEIPT *%0A%0A👤 *Player Name:* ${d.playerName}%0A🔲 *Table Played:* ${d.tableName}%0A🕹 *Total Frames:* ${d.framesCount}%0A💰 *Total Cost:* ₹${d.totalBill}%0A💵 *Amount Paid:* ₹${d.paidNow}%0A🛑 *Pending Balance:* ₹${d.totalBill - d.paidNow}%0A%0AView live logs on your dashboard! ✨`;
            let phone = d.phone;
            if (!phone.startsWith("91")) {
                phone = "91" + phone;
            }
            window.open(
                `https://api.whatsapp.com/send?phone=${phone}&text=${messageText}`,
                "_blank",
            );
            this.lastSubmittedData = null;
        },
        sendWhatsAppReminder(player) {
            let phone = "";
            if (player.email) {
                const match = player.email.match(/\d+/);
                if (match) {
                    phone = match[0];
                }
            }
            if (!phone || phone.length < 10) {
                phone = player.phone || "";
            }
            if (!phone || phone.length < 10) {
                phone = prompt(
                    `Please enter WhatsApp number for ${player.name}:`,
                );
                if (!phone) return;
            }
            if (!phone.startsWith("91") && phone.length === 10) {
                phone = "91" + phone;
            }
            const title = encodeURIComponent(
                `*⚠️ PENDING DUES ALERT - SNOOKER CLUB* \n\n`,
            );
            const body = encodeURIComponent(
                `Hello *${player.name}*,\n\nThis is a friendly reminder that your balance is pending.\n\n🛑 *Total Pending Due:* ₹${player.outstanding_due}\n\nThank you! 🙏🎱`,
            );
            window.open(
                `https://api.whatsapp.com/send?phone=${phone}&text=${title}${body}`,
                "_blank",
            );
        },
        async changeAdminCredentials() {
            try {
                const response = await axios.post("/api/admin/update-profile", {
                    new_email: this.adminUpdateForm.new_email,
                    new_password: this.adminUpdateForm.new_password,
                });
                if (response.data.success) {
                    alert(
                        "Admin Credentials Updated Successfully! Redirecting to Login...",
                    );
                    localStorage.clear();
                    window.location.href = "/";
                }
            } catch (err) {
                alert("Error saving credentials.");
            }
        },
        formatCurrency(val) {
            return "₹" + parseFloat(val).toFixed(2);
        },
        logout() {
            localStorage.clear();
            window.location.href = "/";
        },
        avatarColor(name) {
            const colors = [
                "linear-gradient(135deg,#10b981,#059669)",
                "linear-gradient(135deg,#3b82f6,#1d4ed8)",
                "linear-gradient(135deg,#8b5cf6,#6d28d9)",
                "linear-gradient(135deg,#f59e0b,#d97706)",
                "linear-gradient(135deg,#ec4899,#be185d)",
                "linear-gradient(135deg,#06b6d4,#0891b2)",
            ];
            let hash = 0;
            for (let i = 0; i < name.length; i++) {
                hash = name.charCodeAt(i) + ((hash << 5) - hash);
            }
            return colors[Math.abs(hash) % colors.length];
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
.admin-root {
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
.a-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(120px);
    opacity: 0.18;
}
.a-orb-1 {
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, #10b981, transparent 70%);
    top: -200px;
    right: -150px;
}
.a-orb-2 {
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, #064e3b, transparent 70%);
    bottom: -150px;
    left: -150px;
}
.a-orb-3 {
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, #065f46, transparent 70%);
    top: 40%;
    left: 30%;
    opacity: 0.08;
}
.grid-mesh {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(16, 185, 129, 0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(16, 185, 129, 0.03) 1px, transparent 1px);
    background-size: 56px 56px;
}

/* ─── NAV ───────────────────────────────────────────────── */
.admin-nav {
    position: relative;
    z-index: 50;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 28px;
    height: 68px;
    background: rgba(3, 15, 8, 0.9);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(16, 185, 129, 0.1);
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.5);
}
.nav-left {
    display: flex;
    align-items: center;
    gap: 16px;
}
.nav-brand {
    display: flex;
    align-items: center;
    gap: 12px;
}
.nav-ball {
    font-size: 26px;
    filter: drop-shadow(0 0 12px rgba(16, 185, 129, 0.6));
}
.nav-eyebrow {
    display: block;
    font-size: 9.5px;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #6ee7b7;
    font-weight: 600;
}
.nav-heading {
    font-size: 17px;
    font-weight: 800;
    color: #f0fdf4;
    letter-spacing: -0.3px;
}
.btn-add-player {
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 9px 16px;
    background: rgba(16, 185, 129, 0.1);
    border: 1px solid rgba(16, 185, 129, 0.25);
    border-radius: 8px;
    color: #6ee7b7;
    font-size: 13px;
    font-weight: 700;
    font-family: "Plus Jakarta Sans", sans-serif;
    cursor: pointer;
    transition: all 0.2s ease;
}
.btn-add-player:hover,
.btn-add-player.active {
    background: rgba(16, 185, 129, 0.18);
    border-color: rgba(16, 185, 129, 0.4);
    color: #10b981;
    transform: translateY(-1px);
    box-shadow: 0 4px 16px rgba(16, 185, 129, 0.2);
}
.nav-btn-icon {
    width: 14px;
    height: 14px;
}
.btn-nav-logout {
    display: flex;
    align-items: center;
    gap: 7px;
    padding: 9px 16px;
    background: rgba(239, 68, 68, 0.08);
    border: 1px solid rgba(239, 68, 68, 0.18);
    border-radius: 8px;
    color: #fca5a5;
    font-size: 13px;
    font-weight: 600;
    font-family: "Plus Jakarta Sans", sans-serif;
    cursor: pointer;
    transition: all 0.2s ease;
}
.btn-nav-logout svg {
    width: 16px;
    height: 16px;
}
.btn-nav-logout:hover {
    background: rgba(239, 68, 68, 0.15);
    border-color: rgba(239, 68, 68, 0.35);
    color: #ef4444;
    transform: translateY(-1px);
}

/* ─── BODY ──────────────────────────────────────────────── */
.admin-body {
    position: relative;
    z-index: 5;
    padding: 24px 28px;
    max-width: 1500px;
    margin: 0 auto;
}

/* ─── REGISTER PANEL ────────────────────────────────────── */
.panel-slide-enter-active {
    transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}
.panel-slide-leave-active {
    transition: all 0.25s ease;
}
.panel-slide-enter-from {
    opacity: 0;
    transform: translateY(-16px);
}
.panel-slide-leave-to {
    opacity: 0;
    transform: translateY(-8px);
}

.register-panel {
    background: rgba(5, 20, 10, 0.8);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(16, 185, 129, 0.18);
    border-radius: 14px;
    padding: 22px 24px;
    margin-bottom: 24px;
    box-shadow: 0 8px 40px rgba(0, 0, 0, 0.4);
}
.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}
.panel-title-row {
    display: flex;
    align-items: center;
    gap: 10px;
}
.panel-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 8px rgba(16, 185, 129, 0.7);
}
.panel-title {
    font-size: 15px;
    font-weight: 700;
    color: #a7f3d0;
}
.panel-close {
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(239, 68, 68, 0.08);
    border: 1px solid rgba(239, 68, 68, 0.15);
    border-radius: 7px;
    color: #fca5a5;
    cursor: pointer;
    transition: all 0.15s ease;
}
.panel-close svg {
    width: 14px;
    height: 14px;
}
.panel-close:hover {
    background: rgba(239, 68, 68, 0.18);
    color: #ef4444;
}

.reg-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.reg-fields {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.reg-success {
    margin-top: 18px;
    background: rgba(16, 185, 129, 0.07);
    border: 1px solid rgba(16, 185, 129, 0.18);
    border-radius: 10px;
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.success-icon-wrap {
    font-size: 22px;
}
.success-msg {
    font-size: 13px;
    color: #6ee7b7;
    line-height: 1.6;
    white-space: pre-line;
    font-weight: 500;
}

/* ─── GRAND KPI ─────────────────────────────────────────── */
.grand-kpi {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(244, 63, 94, 0.06);
    border: 1px solid rgba(244, 63, 94, 0.15);
    border-left: 4px solid #f43f5e;
    border-radius: 14px;
    padding: 20px 24px;
    margin-bottom: 24px;
    box-shadow: 0 4px 24px rgba(0, 0, 0, 0.3);
}
.grand-kpi-left {
    display: flex;
    align-items: center;
    gap: 16px;
}
.grand-icon-wrap {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(244, 63, 94, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    color: #f43f5e;
}
.grand-icon-wrap svg {
    width: 24px;
    height: 24px;
}
.grand-label {
    display: block;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: #94a3b8;
    font-weight: 600;
    margin-bottom: 4px;
}
.grand-amount {
    font-size: 34px;
    font-weight: 800;
    color: #f43f5e;
    letter-spacing: -1px;
    text-shadow: 0 0 24px rgba(244, 63, 94, 0.35);
    line-height: 1;
}
.grand-kpi-pulse {
    position: relative;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.pulse-ring {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    border: 2px solid rgba(244, 63, 94, 0.4);
    animation: pulse-expand 2s ease-out infinite;
}
.pulse-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: #f43f5e;
    box-shadow: 0 0 12px rgba(244, 63, 94, 0.6);
}
@keyframes pulse-expand {
    0% {
        transform: scale(0.8);
        opacity: 1;
    }
    100% {
        transform: scale(1.6);
        opacity: 0;
    }
}

/* ─── COLUMNS ───────────────────────────────────────────── */
.admin-columns {
    display: grid;
    grid-template-columns: 420px 1fr;
    gap: 24px;
    align-items: start;
}
.forms-col {
    display: flex;
    flex-direction: column;
    gap: 24px;
    position: sticky;
    top: 20px;
}

/* ─── GLASS CARD ────────────────────────────────────────── */
.glass-card {
    background: rgba(8, 22, 12, 0.72);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(16, 185, 129, 0.1);
    border-radius: 16px;
    padding: 22px 24px;
    box-shadow: 0 4px 30px rgba(0, 0, 0, 0.35);
    transition: box-shadow 0.25s ease;
}
.glass-card:hover {
    box-shadow: 0 8px 50px rgba(0, 0, 0, 0.5);
}
.card-section-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
}
.section-label {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14.5px;
    font-weight: 700;
}
.blue-label {
    color: #60a5fa;
}
.amber-label {
    color: #fbbf24;
}
.red-label {
    color: #fb7185;
}
.section-emoji {
    font-size: 16px;
}
.card-divider {
    height: 1px;
    background: linear-gradient(
        90deg,
        rgba(16, 185, 129, 0.15),
        rgba(16, 185, 129, 0.03),
        transparent
    );
    margin-bottom: 18px;
}

/* ─── FORM ELEMENTS ─────────────────────────────────────── */
.entry-form,
.cred-form {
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
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: #a7f3d0;
    display: flex;
    align-items: center;
    gap: 6px;
}
.optional-tag {
    font-weight: 400;
    text-transform: none;
    letter-spacing: 0;
    color: #475569;
    font-size: 10px;
}
.lbl-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: #10b981;
    flex-shrink: 0;
}
.amber-dot {
    background: #f59e0b;
}

/* Input */
.inp-wrap {
    display: flex;
    align-items: center;
    background: rgba(2, 10, 5, 0.7);
    border: 1px solid rgba(16, 185, 129, 0.12);
    border-radius: 9px;
    transition: all 0.2s ease;
}
.inp-wrap.focused,
.inp-wrap:focus-within {
    border-color: rgba(16, 185, 129, 0.4);
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.08);
    background: rgba(2, 12, 6, 0.85);
}
.inp-amber.focused,
.inp-amber:focus-within {
    border-color: rgba(245, 158, 11, 0.4);
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.08);
}
.inp-ico {
    width: 16px;
    height: 16px;
    margin-left: 12px;
    flex-shrink: 0;
    color: #34d399;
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
    width: 100%;
}
.inp-wrap input::placeholder {
    color: rgba(110, 231, 183, 0.2);
}

/* Select */
.select-wrap {
    position: relative;
}
.select-wrap select {
    width: 100%;
    padding: 11px 36px 11px 14px;
    background: rgba(2, 10, 5, 0.7);
    border: 1px solid rgba(16, 185, 129, 0.12);
    border-radius: 9px;
    color: #f0fdf4;
    font-size: 14px;
    font-family: "Plus Jakarta Sans", sans-serif;
    font-weight: 500;
    outline: none;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    transition: all 0.2s ease;
}
.select-wrap select:focus {
    border-color: rgba(16, 185, 129, 0.4);
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.08);
    background: rgba(2, 12, 6, 0.85);
}
.select-wrap select option {
    background: #0d1f10;
    color: #e2e8f0;
}
.select-chevron {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    width: 14px;
    height: 14px;
    color: #34d399;
    pointer-events: none;
}

/* Two col */
.two-col-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

/* Bill display */
.bill-display {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: rgba(56, 189, 248, 0.06);
    border: 1px solid rgba(56, 189, 248, 0.15);
    border-radius: 10px;
    padding: 14px 16px;
}
.bill-label {
    font-size: 13px;
    font-weight: 600;
    color: #64748b;
}
.bill-amount {
    font-size: 26px;
    font-weight: 800;
    color: #38bdf8;
    letter-spacing: -0.5px;
    text-shadow: 0 0 16px rgba(56, 189, 248, 0.3);
}

/* Payment section */
.payment-section {
    background: rgba(2, 8, 4, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 10px;
    padding: 14px;
}
.payment-header {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 12px;
}
.pay-ico {
    width: 16px;
    height: 16px;
    color: #6ee7b7;
    flex-shrink: 0;
}
.payment-title {
    font-size: 12.5px;
    font-weight: 700;
    color: #a7f3d0;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Submit button */
.btn-submit-frame {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 13px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    border: none;
    border-radius: 10px;
    color: white;
    font-size: 14.5px;
    font-weight: 700;
    font-family: "Plus Jakarta Sans", sans-serif;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 18px rgba(59, 130, 246, 0.3);
}
.btn-ico {
    width: 16px;
    height: 16px;
}
.btn-submit-frame:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(59, 130, 246, 0.45);
}

/* Save player */
.btn-save-player {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 11px 20px;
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
    align-self: flex-start;
}
.btn-save-player:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(16, 185, 129, 0.4);
}

/* Save credentials */
.btn-save-creds {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 13px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    border: none;
    border-radius: 10px;
    color: white;
    font-size: 14.5px;
    font-weight: 700;
    font-family: "Plus Jakarta Sans", sans-serif;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 18px rgba(245, 158, 11, 0.25);
}
.btn-save-creds:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(245, 158, 11, 0.4);
}

/* WhatsApp button */
.btn-whatsapp {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    background: linear-gradient(135deg, #25d366, #128c7e);
    border: none;
    border-radius: 9px;
    color: white;
    font-size: 13.5px;
    font-weight: 700;
    font-family: "Plus Jakarta Sans", sans-serif;
    cursor: pointer;
    transition: all 0.2s ease;
    box-shadow: 0 4px 16px rgba(37, 211, 102, 0.25);
}
.wa-ico {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
}
.btn-whatsapp:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(37, 211, 102, 0.4);
}

/* Success block */
.success-block {
    margin-top: 16px;
    background: rgba(16, 185, 129, 0.07);
    border: 1px solid rgba(16, 185, 129, 0.18);
    border-radius: 10px;
    padding: 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    text-align: center;
}
.success-check {
    font-size: 24px;
}
.success-text {
    font-size: 13px;
    font-weight: 600;
    color: #6ee7b7;
}

/* Frame message */
.frame-msg {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 12px;
    padding: 11px 14px;
    background: rgba(56, 189, 248, 0.08);
    border: 1px solid rgba(56, 189, 248, 0.15);
    border-radius: 9px;
    color: #7dd3fc;
    font-size: 13px;
    font-weight: 600;
}
.msg-ico {
    width: 16px;
    height: 16px;
    flex-shrink: 0;
    color: #38bdf8;
}

.fade-up-enter-active {
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.fade-up-enter-from {
    opacity: 0;
    transform: translateY(10px);
}

/* ─── LEDGER ────────────────────────────────────────────── */
.ledger-card {
    padding: 22px 24px;
}
.ledger-meta {
    display: flex;
    align-items: center;
    gap: 12px;
}
.ledger-count {
    font-size: 12px;
    font-weight: 600;
    color: #475569;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(255, 255, 255, 0.07);
    padding: 4px 10px;
    border-radius: 20px;
}
.live-dot-wrap {
    display: flex;
    align-items: center;
    gap: 6px;
}
.live-ring {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: 1.5px solid rgba(16, 185, 129, 0.5);
    animation: live-pulse 1.5s ease-in-out infinite;
    display: block;
}
.live-core {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 6px rgba(16, 185, 129, 0.8);
    display: block;
    margin-left: -8px;
}
.live-label {
    font-size: 10px;
    font-weight: 800;
    color: #10b981;
    letter-spacing: 1px;
}
@keyframes live-pulse {
    0%,
    100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.5;
        transform: scale(1.3);
    }
}

.ledger-scroll {
    overflow-x: auto;
    border-radius: 10px;
    border: 1px solid rgba(255, 255, 255, 0.04);
}
.ledger-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 500px;
}
.ledger-table thead tr {
    background: rgba(2, 8, 4, 0.8);
}
.ledger-table th {
    padding: 12px 16px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.7px;
    color: #334155;
    border-bottom: 1px solid rgba(16, 185, 129, 0.07);
    white-space: nowrap;
}
.ledger-table td {
    padding: 13px 16px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.03);
    font-size: 14px;
    color: #94a3b8;
    transition: background 0.15s ease;
}
.ledger-row:last-child td {
    border-bottom: none;
}
.ledger-row:hover td {
    background: rgba(16, 185, 129, 0.04);
}
.row-due:hover td {
    background: rgba(244, 63, 94, 0.04);
}

.th-num {
    width: 44px;
}
.td-num {
    color: #334155;
    font-size: 12px;
    font-weight: 600;
}
.right-align {
    text-align: right;
}
.center-align {
    text-align: center;
}

.player-name-cell {
    display: flex;
    align-items: center;
    gap: 10px;
}
.player-avatar {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 800;
    color: white;
    flex-shrink: 0;
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.4);
}
.player-name {
    font-size: 14px;
    font-weight: 600;
    color: #e2e8f0;
}

.due-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 13.5px;
    font-weight: 700;
}
.due-red {
    color: #f43f5e;
    background: rgba(244, 63, 94, 0.08);
    border: 1px solid rgba(244, 63, 94, 0.15);
}
.due-green {
    color: #10b981;
    background: rgba(16, 185, 129, 0.08);
    border: 1px solid rgba(16, 185, 129, 0.15);
}

.btn-remind {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    background: rgba(244, 63, 94, 0.08);
    border: 1px solid rgba(244, 63, 94, 0.2);
    border-radius: 7px;
    color: #fda4af;
    font-size: 12px;
    font-weight: 700;
    font-family: "Plus Jakarta Sans", sans-serif;
    cursor: pointer;
    transition: all 0.2s ease;
    white-space: nowrap;
}
.remind-ico {
    width: 13px;
    height: 13px;
}
.btn-remind:hover {
    background: rgba(244, 63, 94, 0.15);
    border-color: rgba(244, 63, 94, 0.35);
    color: #f43f5e;
    transform: scale(1.03);
}
.clear-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
    font-weight: 700;
    color: #10b981;
}
.clear-ico {
    width: 13px;
    height: 13px;
}

.empty-ledger {
    padding: 40px !important;
    text-align: center;
}
.empty-state {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: #1e293b;
    font-size: 13px;
    font-weight: 500;
}
.empty-icon {
    font-size: 30px;
    opacity: 0.4;
}

/* ─── RESPONSIVE ────────────────────────────────────────── */
@media (max-width: 1200px) {
    .admin-columns {
        grid-template-columns: 1fr;
    }
    .forms-col {
        position: static;
    }
}
@media (max-width: 900px) {
    .reg-fields {
        grid-template-columns: 1fr;
    }
    .two-col-row {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 768px) {
    .admin-body {
        padding: 16px;
    }
    .admin-nav {
        padding: 0 16px;
        height: 60px;
    }
    .nav-eyebrow {
        display: none;
    }
    .grand-amount {
        font-size: 26px;
    }
}
@media (max-width: 480px) {
    .nav-brand .nav-ball {
        font-size: 20px;
    }
    .nav-heading {
        font-size: 14px;
    }
    .btn-add-player span,
    .btn-nav-logout {
        font-size: 12px;
        padding: 8px 12px;
    }
}
</style>
