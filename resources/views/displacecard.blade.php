<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sensitive Data</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        iframe {
            height: 24px;
            width: 100%;
        }

        /* Shimmer effect */
        .skeleton {
            background: linear-gradient(90deg, #e5e7eb 25%, #f3f4f6 50%, #e5e7eb 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }
    </style>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen px-4">
    <div class="bg-white shadow-lg rounded-2xl p-6 w-full max-w-md">
        <h2 class="text-xl font-semibold text-gray-800 mb-6 text-center">💳 Sensitive Data</h2>

        <!-- Card Number -->
        <div class="mb-5">
            <label class="block text-gray-600 text-sm mb-2">Card Number</label>
            <div class="flex items-center bg-gray-50 border rounded-lg px-3 py-2">
                <div id="cardNumber" class="skeleton h-6 flex-1 rounded-md"></div>
                {{-- <button onclick="copyToClipboard('cardNumber')"
                    class="ml-2 text-sm text-blue-600 hover:text-blue-800">📋</button> --}}
            </div>
        </div>

        <!-- CVV2 -->
        <div class="mb-5">
            <label class="block text-gray-600 text-sm mb-2">CVV2</label>
            <div class="flex items-center bg-gray-50 border rounded-lg px-3 py-2">
                <div id="cvv2" class="skeleton h-6 flex-1 rounded-md"></div>
                {{-- <button onclick="copyToClipboard('cvv2')"
                    class="ml-2 text-sm text-blue-600 hover:text-blue-800">📋</button> --}}
            </div>
        </div>

        <!-- PIN -->
        <div class="mb-5">
            <label class="block text-gray-600 text-sm mb-2">Default PIN</label>
            <div class="flex items-center bg-gray-50 border rounded-lg px-3 py-2">
                <div id="pin" class="skeleton h-6 flex-1 rounded-md"></div>
                {{-- <button onclick="copyToClipboard('pin')"
                    class="ml-2 text-sm text-blue-600 hover:text-blue-800">📋</button> --}}
            </div>
        </div>

        <p id="copyMessage" class="text-center text-green-600 text-sm hidden mt-3">Copied!</p>
    </div>

    <!-- Secure Proxy Script -->
    <script type="text/javascript" src="https://js.securepro.xyz/sudo-show/1.1/ACiWvWF9tYAez4M498DHs.min.js"></script>

    <script type="text/javascript">
        const vaultId = "vdl2xefo5";
        const cvv2Secret = SecureProxy.create(vaultId);
        const numberSecret = SecureProxy.create(vaultId);
        const pinSecret = SecureProxy.create(vaultId);
        const cardToken = '{{ $token }}';
        const cardId = '{{ $card_id }}';

        async function renderSecureData() {
            try {
                // Render Card Number
                const cardNumberIframe = numberSecret.request({
                    name: 'pan-text',
                    method: 'GET',
                    path: `/cards/${cardId}/secure-data/number`,
                    headers: {
                        "Authorization": `Bearer ${cardToken}`
                    },
                    htmlWrapper: 'text',
                    jsonPathSelector: 'data.number',
                    serializers: [
                        numberSecret.SERIALIZERS.replace(
                            '(\\d{4})(\\d{4})(\\d{4})(\\d{4})',
                            '$1 $2 $3 $4 '
                        ),
                    ]
                });

                await cardNumberIframe.render('#cardNumber');
                document.getElementById('cardNumber').classList.remove('skeleton');

                // Render CVV2
                const cvv2iframe = cvv2Secret.request({
                    name: 'cvv-text',
                    method: 'GET',
                    path: `/cards/${cardId}/secure-data/cvv2`,
                    headers: {
                        "Authorization": `Bearer ${cardToken}`
                    },
                    htmlWrapper: 'text',
                    jsonPathSelector: 'data.cvv2',
                    serializers: []
                });

                await cvv2iframe.render('#cvv2');
                document.getElementById('cvv2').classList.remove('skeleton');

                // Render PIN
                const pinIframe = pinSecret.request({
                    name: 'pin-text',
                    method: 'GET',
                    path: `/cards/${cardId}/secure-data/defaultPin`,
                    headers: {
                        "Authorization": `Bearer ${cardToken}`
                    },
                    htmlWrapper: 'text',
                    jsonPathSelector: 'data.defaultPin',
                    serializers: []
                });

                await pinIframe.render('#pin');
                document.getElementById('pin').classList.remove('skeleton');

            } catch (error) {
                console.error("Error rendering secure data:", error);
            }
        }

        // Copy to clipboard function
        function copyToClipboard(elementId) {
            const el = document.getElementById(elementId);
            const text = el.innerText.trim();
            alert("Copying text:", text);

            if (text) {
                navigator.clipboard.writeText(text).then(() => {
                    const msg = document.getElementById("copyMessage");
                    msg.classList.remove("hidden");
                    setTimeout(() => msg.classList.add("hidden"), 1500);
                });
            }
        }

        document.addEventListener('DOMContentLoaded', renderSecureData);
    </script>
</body>

</html>
