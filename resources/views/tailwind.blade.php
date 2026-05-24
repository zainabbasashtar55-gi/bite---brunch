<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <title>Tailwind Practice</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-100">

    <!-- ================= HEADER ================= -->
    <header class="bg-indigo-600 text-white p-6 shadow-lg">
        <h1 class="text-3xl font-bold">Tailwind CSS Practice (Blade)</h1>
        <p class="text-sm opacity-90">Learn all major Tailwind concepts in one file</p>
    </header>

    <!-- ================= CONTAINER ================= -->
    <div class="max-w-7xl mx-auto p-6 space-y-16">

        <!-- ================= TYPOGRAPHY ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Typography</h2>

            <p class="text-base">Normal paragraph text</p>
            <p class="text-lg font-medium">Large medium text</p>
            <p class="text-xl font-bold text-indigo-600">Bold colored text</p>
            <p class="italic underline decoration-dashed">Italic underlined text</p>
            <p class="uppercase tracking-widest">Uppercase tracking</p>
        </section>

        <!-- ================= COLORS & SPACING ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Colors & Spacing</h2>

            <div class="flex space-x-4">
                <div class="p-4 bg-red-500 text-white rounded">Red</div>
                <div class="p-6 bg-green-500 text-white rounded">Green</div>
                <div class="p-8 bg-blue-500 text-white rounded">Blue</div>
            </div>
        </section>

        <!-- ================= FLEXBOX ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Flexbox</h2>

            <div class="flex items-center justify-between bg-white dark:bg-gray-800 p-6 rounded shadow">
                <span>Left</span>
                <span>Center</span>
                <span>Right</span>
            </div>
        </section>

        <!-- ================= GRID ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Grid</h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">Column 1</div>
                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">Column 2</div>
                <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">Column 3</div>
            </div>
        </section>

        <!-- ================= RESPONSIVE ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Responsive Design</h2>

            <div class="p-6 bg-yellow-200 sm:bg-green-200 md:bg-blue-200 lg:bg-purple-200 rounded">
                Resize screen to see color change
            </div>
        </section>

        <!-- ================= BUTTONS & STATES ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Buttons & States</h2>

            <button
                class="px-6 py-2 bg-indigo-600 text-white rounded
                       hover:bg-indigo-700
                       active:scale-95
                       focus:ring-4 focus:ring-indigo-300
                       transition">
                Click Me
            </button>
        </section>

        <!-- ================= FORMS ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Forms</h2>

            <form class="bg-white dark:bg-gray-800 p-6 rounded shadow space-y-4 max-w-md">
                <input type="text" placeholder="Name"
                    class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">

                <input type="email" placeholder="Email"
                    class="w-full p-2 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">

                <select class="w-full p-2 border rounded">
                    <option>Select Option</option>
                    <option>Option 1</option>
                </select>

                <button class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
                    Submit
                </button>
            </form>
        </section>

        <!-- ================= CARDS ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Cards</h2>

            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                    <div class="p-4">
                        <h3 class="font-bold text-lg">Card Title</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Card description</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= ALERTS ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Alerts</h2>

            <div class="p-4 bg-green-100 text-green-700 border-l-4 border-green-600 rounded">
                Success alert
            </div>
        </section>

        <!-- ================= TABLE ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Table</h2>

            <table class="w-full bg-white dark:bg-gray-800 rounded shadow overflow-hidden">
                <thead class="bg-gray-200 dark:bg-gray-700">
                    <tr>
                        <th class="p-3 text-left">Name</th>
                        <th class="p-3 text-left">Email</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-t">
                        <td class="p-3">Zain</td>
                        <td class="p-3">zain@mail.com</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <!-- ================= POSITION & Z-INDEX ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Positioning</h2>

            <div class="relative h-40 bg-gray-300 rounded">
                <div class="absolute top-4 left-4 bg-red-500 text-white px-4 py-2 z-10">
                    Absolute Box
                </div>
            </div>
        </section>

        <!-- ================= DARK MODE ================= -->
        <section>
            <h2 class="text-2xl font-semibold mb-4">Dark Mode</h2>

            <p class="bg-white dark:bg-black p-4 rounded">
                Switch system dark mode to see effect
            </p>
        </section>

    </div>

    <!-- ================= FOOTER ================= -->
    <footer class="text-center p-4 text-sm text-gray-500">
        Tailwind Practice Blade File
    </footer>

</body>

</html>
