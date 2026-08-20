<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Suspended</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded-lg shadow-md max-w-md w-full text-center">
        <svg class="mx-auto h-16 w-16 text-red-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Account Suspended</h1>
        <p class="text-gray-600 mb-6">
            The subscription for the domain <strong class="text-gray-900">{{ $domain ?? 'this website' }}</strong> has expired or has been suspended.
        </p>
        <p class="text-sm text-gray-500">
            Please contact the administrator or renew your subscription through the <a href="https://fsystemhub.com" class="text-indigo-600 hover:text-indigo-800 underline font-medium" target="_blank" rel="noopener noreferrer">central portal</a> to restore access.
        </p>
    </div>
</body>
</html>