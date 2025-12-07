<!-- ====== EMERGENCY CONTACT SECTION (UNIFIED) ====== -->
<div class="emergency-contact-wrapper">
    <div class="emergency-contact-card">
        <div class="emergency-header">
            <h3>⚠️ Liên Hệ Khẩn Cấp</h3>
        </div>
        <p class="emergency-description">
            Nếu phát hiện trường hợp nguy hiểm, vui lòng liên hệ ngay:
        </p>
        <div class="emergency-contacts">
            <div class="emergency-item">
                <span class="emergency-number police">🚨 Công an: 113</span>
            </div>
            <span class="emergency-divider">|</span>
            <div class="emergency-item">
                <span class="emergency-number child"
                    >📞 Tổng đài trẻ em: 111</span
                >
            </div>
            <span class="emergency-divider">|</span>
            <div class="emergency-item">
                <span class="emergency-number school"
                    >🏫 Nhà trường: 0274.374.8900</span
                >
            </div>
        </div>
    </div>
</div>

<style>
    .emergency-contact-wrapper {
        margin: 2rem 0;
    }
    .emergency-contact-card {
        max-width: 1100px;
        margin: 0 auto;
        padding: 2rem;
        background: linear-gradient(135deg, #fef2f2, #fee2e2);
        border: 2px solid #fca5a5;
        border-radius: 16px;
        box-shadow: 0 8px 24px rgba(239, 68, 68, 0.15);
        text-align: center;
    }
    body.dark-mode .emergency-contact-card {
        background: linear-gradient(135deg, #7f1d1d, #991b1b);
        border-color: rgba(239, 68, 68, 0.5);
    }
    .emergency-header {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }
    .emergency-header svg {
        color: #dc2626;
        flex-shrink: 0;
    }
    body.dark-mode .emergency-header svg {
        color: #fca5a5;
    }
    .emergency-header h3 {
        font-size: 2.5rem;
        color: #dc2626;
    }
    .emergency-header h4 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #dc2626;
        margin: 0;
    }
    body.dark-mode .emergency-header h3,
    body.dark-mode .emergency-header h4 {
        color: #fca5a5;
    }
    .emergency-description {
        font-size: 1.5rem;
        color: #374151;
        margin-bottom: 1.5rem;
        line-height: 1.6;
    }
    body.dark-mode .emergency-description {
        color: #e5e7eb;
    }
    .emergency-contacts {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        align-items: center;
        gap: 1rem;
        flex-direction: row;
    }
    .emergency-item {
        transition: transform 0.3s ease;
        min-width: 160px;
    }
    .emergency-item:hover {
        transform: scale(1.1);
    }
    .emergency-number {
        font-size: 1.5rem;
        font-weight: 700;
        display: inline-block;
        word-break: break-word;
    }
    .emergency-number.police {
        color: #2563eb;
    }
    .emergency-number.child {
        color: #16a34a;
    }
    .emergency-number.school {
        color: #9333ea;
    }
    body.dark-mode .emergency-number.police {
        color: #60a5fa;
    }
    body.dark-mode .emergency-number.child {
        color: #4ade80;
    }
    body.dark-mode .emergency-number.school {
        color: #c084fc;
    }
    .emergency-divider {
        color: #9ca3af;
        font-size: 1.2rem;
    }
    body.dark-mode .emergency-divider {
        color: #6b7280;
    }
    @media (max-width: 768px) {
        .emergency-contact-wrapper {
            padding: 0 0.5rem;
        }
        .emergency-contact-card {
            padding: 1.25rem;
        }
        .emergency-header h3 {
            font-size: 1.8rem;
        }
        .emergency-header h4 {
            font-size: 1.2rem;
        }
        .emergency-header svg {
            width: 20px;
            height: 20px;
        }
        .emergency-description {
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }
        .emergency-contacts {
            flex-direction: column;
            gap: 0.2rem;
            align-items: stretch;
        }
        .emergency-item {
            min-width: unset;
            width: 100%;
            margin-bottom: 2px;
            text-align: center;
        }
        .emergency-number {
            font-size: 1.2rem !important;
            line-height: 1.6;
            padding: 2px 0;
        }
        .emergency-divider {
            display: none !important;
        }
    }
</style>
