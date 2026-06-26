<template>
    <div class="login-root">
        <!-- Animated ambient background -->
        <div class="ambient-bg">
            <div class="orb orb-1"></div>
            <div class="orb orb-2"></div>
            <div class="orb orb-3"></div>
            <div class="grid-overlay"></div>
        </div>

        <!-- Background image with overlay -->
        <div class="login-bg-image"></div>

        <div class="login-stage">
            <div class="login-card" :class="{ 'card-shake': shaking }">
                <!-- Brand Header -->
                <div class="card-brand">
                    <div class="brand-icon-wrap">
                        <span class="brand-icon">🎱</span>
                        <div class="brand-icon-glow"></div>
                    </div>
                    <h1 class="brand-title">The Snooker Club</h1>
                    <p class="brand-sub">Premium Members Dashboard</p>
                </div>

                <!-- Divider -->
                <div class="card-divider">
                    <span class="divider-line"></span>
                    <span class="divider-dot"></span>
                    <span class="divider-line"></span>
                </div>

                <!-- Login Form -->
                <form
                    @submit.prevent="handleLogin"
                    class="login-form"
                    novalidate
                >
                    <div class="field-group">
                        <label class="field-label">
                            <span class="label-icon">✦</span>
                            Username / Email ID
                        </label>
                        <div
                            class="input-wrap"
                            :class="{ focused: emailFocused }"
                        >
                            <svg
                                class="input-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"
                                />
                            </svg>
                            <input
                                v-model="loginForm.email"
                                type="text"
                                placeholder="naam@club.com or admin email"
                                required
                                autocomplete="username"
                                @focus="emailFocused = true"
                                @blur="emailFocused = false"
                            />
                        </div>
                    </div>

                    <div class="field-group">
                        <label class="field-label">
                            <span class="label-icon">✦</span>
                            Secure Password
                        </label>
                        <div
                            class="input-wrap"
                            :class="{ focused: passFocused }"
                        >
                            <svg
                                class="input-icon"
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
                                v-model="loginForm.password"
                                :type="showPass ? 'text' : 'password'"
                                placeholder="••••••••"
                                required
                                autocomplete="current-password"
                                @focus="passFocused = true"
                                @blur="passFocused = false"
                            />
                            <button
                                type="button"
                                class="toggle-pass"
                                @click="showPass = !showPass"
                                tabindex="-1"
                            >
                                <svg
                                    v-if="!showPass"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"
                                    />
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                    />
                                </svg>
                                <svg
                                    v-else
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"
                                    />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button
                        type="submit"
                        class="btn-auth"
                        :class="{ loading: isLoading }"
                        :disabled="isLoading"
                    >
                        <span v-if="!isLoading" class="btn-auth-inner">
                            <svg
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                class="btn-icon"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"
                                />
                            </svg>
                            Authenticate & Enter
                        </span>
                        <span v-else class="btn-loading">
                            <span class="spinner"></span>
                            Verifying...
                        </span>
                        <div class="btn-shimmer"></div>
                    </button>
                </form>

                <!-- Error State -->
                <transition name="slide-up">
                    <div v-if="errorMessage" class="error-alert">
                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            class="alert-icon"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"
                            />
                        </svg>
                        <span>{{ errorMessage }}</span>
                    </div>
                </transition>

                <!-- Footer Tag -->
                <p class="card-footer-tag">
                    Secured · Members Only · Premium Access
                </p>
            </div>
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    data() {
        return {
            loginForm: {
                email: "",
                password: "",
            },
            errorMessage: "",
            isLoading: false,
            emailFocused: false,
            passFocused: false,
            showPass: false,
            shaking: false,
        };
    },
    methods: {
        async handleLogin() {
            try {
                this.errorMessage = "";
                this.isLoading = true;
                const response = await axios.post(
                    "/api/auth/login",
                    this.loginForm,
                );

                if (response.data.success) {
                    localStorage.setItem("user_role", response.data.role);
                    localStorage.setItem("user_email", response.data.email);

                    if (response.data.role === "admin") {
                        window.location.href = "/admin";
                    } else {
                        window.location.href = "/player";
                    }
                }
            } catch (err) {
                this.isLoading = false;
                if (err.response && err.response.data) {
                    this.errorMessage = err.response.data.message;
                } else {
                    this.errorMessage =
                        "Connection matrix failed. Please retry!";
                }
                this.shaking = true;
                setTimeout(() => (this.shaking = false), 600);
            }
        },
    },
};
</script>

<style scoped>
@import url("https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap");

/* ─── RESET & ROOT ─────────────────────────────────────── */
*,
*::before,
*::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

.login-root {
    font-family: "Plus Jakarta Sans", sans-serif;
    min-height: 100vh;
    width: 100vw;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #020c07;
    position: relative;
    overflow: hidden;
}

/* ─── BACKGROUND LAYERS ────────────────────────────────── */
.login-bg-image {
    position: fixed;
    inset: 0;
    background-image: url("/images/club-ivory.jpg");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0.12;
    z-index: 0;
}

.ambient-bg {
    position: fixed;
    inset: 0;
    z-index: 1;
    pointer-events: none;
}

.orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.35;
    animation: float-orb 8s ease-in-out infinite alternate;
}
.orb-1 {
    width: 400px;
    height: 400px;
    background: radial-gradient(circle, #10b981 0%, transparent 70%);
    top: -100px;
    left: -100px;
    animation-delay: 0s;
}
.orb-2 {
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, #065f46 0%, transparent 70%);
    bottom: -80px;
    right: -80px;
    animation-delay: -3s;
}
.orb-3 {
    width: 200px;
    height: 200px;
    background: radial-gradient(circle, #34d399 0%, transparent 70%);
    top: 50%;
    left: 60%;
    opacity: 0.15;
    animation-delay: -5s;
}
.grid-overlay {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(16, 185, 129, 0.04) 1px, transparent 1px),
        linear-gradient(90deg, rgba(16, 185, 129, 0.04) 1px, transparent 1px);
    background-size: 48px 48px;
}
@keyframes float-orb {
    from {
        transform: translate(0, 0) scale(1);
    }
    to {
        transform: translate(30px, 20px) scale(1.1);
    }
}

/* ─── LOGIN STAGE ──────────────────────────────────────── */
.login-stage {
    position: relative;
    z-index: 10;
    width: 100%;
    max-width: 440px;
    padding: 20px;
}

/* ─── CARD ─────────────────────────────────────────────── */
.login-card {
    background: rgba(10, 20, 15, 0.72);
    backdrop-filter: blur(24px);
    -webkit-backdrop-filter: blur(24px);
    border: 1px solid rgba(16, 185, 129, 0.2);
    border-radius: 20px;
    padding: 44px 40px 36px;
    box-shadow:
        0 0 0 1px rgba(16, 185, 129, 0.08),
        0 32px 64px -12px rgba(0, 0, 0, 0.7),
        inset 0 1px 0 rgba(255, 255, 255, 0.06);
    animation: card-in 0.6s cubic-bezier(0.16, 1, 0.3, 1) both;
    transition:
        transform 0.3s ease,
        box-shadow 0.3s ease;
}
.login-card:hover {
    box-shadow:
        0 0 0 1px rgba(16, 185, 129, 0.15),
        0 40px 80px -12px rgba(0, 0, 0, 0.8),
        inset 0 1px 0 rgba(255, 255, 255, 0.08);
}
@keyframes card-in {
    from {
        opacity: 0;
        transform: translateY(24px) scale(0.97);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* Shake animation for failed login */
.card-shake {
    animation: shake 0.5s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
}
@keyframes shake {
    10%,
    90% {
        transform: translateX(-2px);
    }
    20%,
    80% {
        transform: translateX(4px);
    }
    30%,
    50%,
    70% {
        transform: translateX(-6px);
    }
    40%,
    60% {
        transform: translateX(6px);
    }
}

/* ─── BRAND HEADER ─────────────────────────────────────── */
.card-brand {
    text-align: center;
    margin-bottom: 28px;
}
.brand-icon-wrap {
    position: relative;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 16px;
}
.brand-icon {
    font-size: 48px;
    display: block;
    filter: drop-shadow(0 0 20px rgba(16, 185, 129, 0.6));
    animation: pulse-icon 2.5s ease-in-out infinite;
    position: relative;
    z-index: 1;
}
.brand-icon-glow {
    position: absolute;
    inset: -12px;
    border-radius: 50%;
    background: radial-gradient(
        circle,
        rgba(16, 185, 129, 0.2) 0%,
        transparent 70%
    );
    animation: pulse-icon 2.5s ease-in-out infinite;
}
@keyframes pulse-icon {
    0%,
    100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.75;
        transform: scale(1.05);
    }
}
.brand-title {
    font-size: 26px;
    font-weight: 800;
    color: #f0fdf4;
    letter-spacing: -0.5px;
    line-height: 1.2;
    text-shadow: 0 2px 12px rgba(0, 0, 0, 0.5);
}
.brand-sub {
    font-size: 13px;
    color: #6ee7b7;
    font-weight: 500;
    margin-top: 6px;
    letter-spacing: 0.8px;
    text-transform: uppercase;
}

/* ─── DIVIDER ──────────────────────────────────────────── */
.card-divider {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 28px;
}
.divider-line {
    flex: 1;
    height: 1px;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(16, 185, 129, 0.3),
        transparent
    );
}
.divider-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 8px #10b981;
    flex-shrink: 0;
}

/* ─── FORM FIELDS ──────────────────────────────────────── */
.login-form {
    display: flex;
    flex-direction: column;
    gap: 18px;
}
.field-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.field-label {
    font-size: 12.5px;
    font-weight: 600;
    color: #a7f3d0;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    display: flex;
    align-items: center;
    gap: 6px;
}
.label-icon {
    color: #10b981;
    font-size: 10px;
}
.input-wrap {
    position: relative;
    display: flex;
    align-items: center;
    background: rgba(2, 20, 10, 0.6);
    border: 1px solid rgba(16, 185, 129, 0.15);
    border-radius: 10px;
    transition: all 0.25s ease;
}
.input-wrap.focused {
    border-color: rgba(16, 185, 129, 0.5);
    background: rgba(2, 20, 10, 0.8);
    box-shadow:
        0 0 0 3px rgba(16, 185, 129, 0.12),
        inset 0 1px 0 rgba(255, 255, 255, 0.04);
}
.input-icon {
    width: 18px;
    height: 18px;
    margin-left: 14px;
    flex-shrink: 0;
    color: #34d399;
    transition: color 0.2s;
}
.input-wrap.focused .input-icon {
    color: #10b981;
}
.input-wrap input {
    flex: 1;
    padding: 13px 14px;
    background: transparent;
    border: none;
    outline: none;
    color: #f0fdf4;
    font-size: 14.5px;
    font-family: "Plus Jakarta Sans", sans-serif;
    font-weight: 500;
}
.input-wrap input::placeholder {
    color: rgba(110, 231, 183, 0.3);
}
.toggle-pass {
    background: none;
    border: none;
    cursor: pointer;
    padding: 8px 12px;
    color: rgba(110, 231, 183, 0.4);
    transition: color 0.2s;
    display: flex;
    align-items: center;
}
.toggle-pass svg {
    width: 18px;
    height: 18px;
}
.toggle-pass:hover {
    color: #10b981;
}

/* ─── AUTH BUTTON ──────────────────────────────────────── */
.btn-auth {
    position: relative;
    width: 100%;
    padding: 14px;
    margin-top: 8px;
    background: linear-gradient(135deg, #10b981, #059669);
    border: none;
    border-radius: 10px;
    color: #fff;
    font-size: 15px;
    font-weight: 700;
    font-family: "Plus Jakarta Sans", sans-serif;
    cursor: pointer;
    overflow: hidden;
    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
    box-shadow: 0 4px 20px rgba(16, 185, 129, 0.35);
}
.btn-auth:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(16, 185, 129, 0.5);
}
.btn-auth:active:not(:disabled) {
    transform: translateY(0px);
}
.btn-auth:disabled {
    opacity: 0.75;
    cursor: not-allowed;
}
.btn-auth-inner {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.btn-icon {
    width: 18px;
    height: 18px;
}
.btn-shimmer {
    position: absolute;
    top: 0;
    left: -100%;
    width: 60%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, 0.15),
        transparent
    );
    transform: skewX(-20deg);
    animation: shimmer 2.5s infinite;
}
@keyframes shimmer {
    0% {
        left: -100%;
    }
    100% {
        left: 200%;
    }
}
.btn-loading {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}
.spinner {
    width: 18px;
    height: 18px;
    border: 2px solid rgba(255, 255, 255, 0.3);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
    flex-shrink: 0;
}
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

/* ─── ERROR ALERT ──────────────────────────────────────── */
.error-alert {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 16px;
    background: rgba(244, 63, 94, 0.1);
    border: 1px solid rgba(244, 63, 94, 0.25);
    border-radius: 10px;
    padding: 12px 14px;
    color: #fda4af;
    font-size: 13.5px;
    font-weight: 500;
}
.alert-icon {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
    color: #f43f5e;
}

.slide-up-enter-active {
    transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
}
.slide-up-leave-active {
    transition: all 0.2s ease;
}
.slide-up-enter-from {
    opacity: 0;
    transform: translateY(8px);
}
.slide-up-leave-to {
    opacity: 0;
    transform: translateY(-4px);
}

/* ─── FOOTER TAG ───────────────────────────────────────── */
.card-footer-tag {
    text-align: center;
    margin-top: 24px;
    font-size: 11.5px;
    color: rgba(110, 231, 183, 0.25);
    letter-spacing: 1.5px;
    text-transform: uppercase;
    font-weight: 500;
}

/* ─── RESPONSIVE ───────────────────────────────────────── */
@media (max-width: 480px) {
    .login-card {
        padding: 32px 24px 28px;
        border-radius: 16px;
    }
    .brand-title {
        font-size: 22px;
    }
    .brand-icon {
        font-size: 42px;
    }
}
</style>
