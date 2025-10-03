<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO Test Results - Dewa Rackindo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">SEO Audit Results</h1>

            <!-- Overall Score -->
            <div class="mb-8">
                <div class="flex items-center mb-4">
                    <h2 class="text-2xl font-semibold text-gray-800 mr-4">Overall SEO Score</h2>
                    <div
                        class="bg-{{ $results['score'] >= 80 ? 'green' : ($results['score'] >= 60 ? 'yellow' : 'red') }}-100 text-{{ $results['score'] >= 80 ? 'green' : ($results['score'] >= 60 ? 'yellow' : 'red') }}-800 px-4 py-2 rounded-full text-2xl font-bold">
                        {{ $results['score'] }}%
                    </div>
                </div>
                <p class="text-gray-600">URL: {{ $results['url'] }}</p>
                <p class="text-gray-600">Tested at: {{ $results['timestamp'] }}</p>
            </div>

            <!-- Technical SEO -->
            <div class="mb-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Technical SEO</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($results['technical_seo'] as $testName => $testResult)
                        @if (is_array($testResult) && isset($testResult['status']))
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium text-gray-900">
                                        {{ ucwords(str_replace('_', ' ', $testName)) }}</h4>
                                    <span
                                        class="px-2 py-1 text-xs rounded-full
                                        {{ $testResult['status'] === 'pass'
                                            ? 'bg-green-100 text-green-800'
                                            : ($testResult['status'] === 'warning'
                                                ? 'bg-yellow-100 text-yellow-800'
                                                : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($testResult['status']) }}
                                    </span>
                                </div>
                                @if (isset($testResult['value']))
                                    <p class="text-sm text-gray-700 mb-1">Value: {{ $testResult['value'] }}</p>
                                @endif
                                @if (isset($testResult['recommendation']))
                                    <p class="text-sm text-red-600">{{ $testResult['recommendation'] }}</p>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Content SEO -->
            <div class="mb-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Content SEO</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($results['content_seo'] as $testName => $testResult)
                        @if (is_array($testResult) && isset($testResult['status']))
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium text-gray-900">
                                        {{ ucwords(str_replace('_', ' ', $testName)) }}</h4>
                                    <span
                                        class="px-2 py-1 text-xs rounded-full
                                        {{ $testResult['status'] === 'pass'
                                            ? 'bg-green-100 text-green-800'
                                            : ($testResult['status'] === 'warning'
                                                ? 'bg-yellow-100 text-yellow-800'
                                                : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($testResult['status']) }}
                                    </span>
                                </div>
                                @if (isset($testResult['word_count']))
                                    <p class="text-sm text-gray-700 mb-1">Word Count: {{ $testResult['word_count'] }}
                                    </p>
                                @endif
                                @if (isset($testResult['recommendation']))
                                    <p class="text-sm text-red-600">{{ $testResult['recommendation'] }}</p>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Performance -->
            <div class="mb-8">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Performance</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($results['performance'] as $testName => $testResult)
                        @if (is_array($testResult) && isset($testResult['status']))
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="font-medium text-gray-900">
                                        {{ ucwords(str_replace('_', ' ', $testName)) }}</h4>
                                    <span
                                        class="px-2 py-1 text-xs rounded-full
                                        {{ $testResult['status'] === 'pass'
                                            ? 'bg-green-100 text-green-800'
                                            : ($testResult['status'] === 'warning'
                                                ? 'bg-yellow-100 text-yellow-800'
                                                : 'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($testResult['status']) }}
                                    </span>
                                </div>
                                @if (isset($testResult['value']))
                                    <p class="text-sm text-gray-700 mb-1">
                                        Value:
                                        {{ $testResult['value'] }}{{ isset($testResult['unit']) ? ' ' . $testResult['unit'] : '' }}
                                    </p>
                                @endif
                                @if (isset($testResult['recommendation']))
                                    <p class="text-sm text-red-600">{{ $testResult['recommendation'] }}</p>
                                @endif
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Quick Links -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ url('/') }}"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        View Homepage
                    </a>
                    <a href="{{ url('/sitemap.xml') }}"
                        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                        View Sitemap
                    </a>
                    <a href="{{ url('/robots.txt') }}"
                        class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition-colors">
                        View Robots.txt
                    </a>
                    <button onclick="window.location.reload()"
                        class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition-colors">
                        Rerun Test
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
