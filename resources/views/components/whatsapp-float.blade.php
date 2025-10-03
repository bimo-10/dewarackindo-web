<div class="whatsapp-float">
    <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Dewarackindo,%20saya%20ingin%20bertanya%20tentang%20produk%20rak"
        target="_blank" class="whatsapp-button" aria-label="Hubungi Admin via WhatsApp">
        <i class="fab fa-whatsapp"></i>
        <span class="whatsapp-text">Hubungi Admin</span>
    </a>
</div>

<style>
    .whatsapp-float {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
        animation: pulse 2s infinite;
    }

    .whatsapp-button {
        display: flex;
        align-items: center;
        gap: 10px;
        background: linear-gradient(135deg, #25d366, #128c7e);
        color: white;
        padding: 15px 20px;
        border-radius: 50px;
        text-decoration: none;
        box-shadow: 0 4px 20px rgba(37, 211, 102, 0.3);
        transition: all 0.3s ease;
        font-weight: 600;
        font-size: 14px;
        max-width: 200px;
    }

    .whatsapp-button:hover {
        background: linear-gradient(135deg, #128c7e, #075e54);
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(37, 211, 102, 0.4);
        color: white;
        text-decoration: none;
    }

    .whatsapp-button i {
        font-size: 24px;
        min-width: 24px;
    }

    .whatsapp-text {
        white-space: nowrap;
        opacity: 1;
        transition: opacity 0.3s ease;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.3);
        }

        50% {
            box-shadow: 0 4px 30px rgba(37, 211, 102, 0.5);
        }

        100% {
            box-shadow: 0 4px 20px rgba(37, 211, 102, 0.3);
        }
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .whatsapp-float {
            bottom: 15px;
            right: 15px;
        }

        .whatsapp-button {
            padding: 12px 16px;
            border-radius: 50px;
            max-width: 160px;
        }

        .whatsapp-text {
            font-size: 13px;
        }

        .whatsapp-button i {
            font-size: 20px;
        }
    }

    @media (max-width: 480px) {
        .whatsapp-button {
            padding: 10px 14px;
            max-width: 140px;
        }

        .whatsapp-text {
            font-size: 12px;
        }

        .whatsapp-button i {
            font-size: 18px;
        }
    }

    /* Accessibility improvements */
    .whatsapp-button:focus {
        outline: 2px solid #25d366;
        outline-offset: 2px;
    }

    .whatsapp-button:active {
        transform: translateY(0);
    }
</style>
