<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @fonts

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <style>
                /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */ @layer properties{@supports (((-webkit-hyphens:none)) and (not (margin-trim:inline))) or ((-moz-orient:inline) and (not (color:rgb(from red r g b)))){*,:before,:after,::backdrop{--tw-translate-x:0;--tw-translate-y:0;--tw-translate-z:0;--tw-rotate-x:initial;--tw-rotate-y:initial;--tw-rotate-z:initial;--tw-skew-x:initial;--tw-skew-y:initial;--tw-space-x-reverse:0;--tw-border-style:solid;--tw-leading:initial;--tw-font-weight:initial;--tw-tracking:initial;--tw-shadow:0 0 #0000;--tw-shadow-color:initial;--tw-shadow-alpha:100%;--tw-inset-shadow:0 0 #0000;--tw-inset-shadow-color:initial;--tw-inset-shadow-alpha:100%;--tw-ring-color:initial;--tw-ring-shadow:0 0 #0000;--tw-inset-ring-color:initial;--tw-inset-ring-shadow:0 0 #0000;--tw-ring-inset:initial;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-offset-shadow:0 0 #0000;--tw-blur:initial;--tw-brightness:initial;--tw-contrast:initial;--tw-grayscale:initial;--tw-hue-rotate:initial;--tw-invert:initial;--tw-opacity:initial;--tw-saturate:initial;--tw-sepia:initial;--tw-drop-shadow:initial;--tw-drop-shadow-color:initial;--tw-drop-shadow-alpha:100%;--tw-drop-shadow-size:initial;--tw-duration:initial;--tw-ease:initial;--tw-content:""}}}@layer theme{:root,:host{--font-sans:"Instrument Sans", ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";--font-serif:ui-serif, Georgia, Cambria, "Times New Roman", Times, serif;--font-mono:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;--color-red-50:oklch(97.1% .013 17.38);--color-red-100:oklch(93.6% .032 17.717);--color-red-200:oklch(88.5% .062 18.334);--color-red-300:oklch(80.8% .114 19.571);--color-red-400:oklch(70.4% .191 22.216);--color-red-500:oklch(63.7% .237 25.331);--color-red-600:oklch(57.7% .245 27.325);--color-red-700:oklch(50.5% .213 27.518);--color-red-800:oklch(44.4% .158 27.325);--color-red-900:oklch(39.5% .126 27.325);--color-red-950:oklch(30.8% .114 28.199);--color-orange-50:oklch(97.7% .026 38.326);--color-orange-100:oklch(94.6% .052 41.116);--color-orange-200:oklch(90.2% .099 41.789);--color-orange-300:oklch(85.8% .154 45.403);--color-orange-400:oklch(79.7% .209 45.712);--color-orange-500:oklch(75.4% .213 45.753);--color-orange-600:oklch(68.5% .199 33.508);--color-orange-700:oklch(60.9% .172 33.324);--color-orange-800:oklch(51.8% .157 33.221);--color-orange-900:oklch(43.4% .137 32.661);--color-orange-950:oklch(32.5% .121 30.116);--color-amber-50:oklch(98.5% .026 45.798);--color-amber-100:oklch(93.8% .056 45.526);--color-amber-200:oklch(88.7% .098 45.331);--color-amber-300:oklch(81.3% .157 45.539);--color-amber-400:oklch(71.4% .221 45.325);--color-amber-500:oklch(61.8% .222 45.17);--color-amber-600:oklch(56.5% .208 45.161);--color-amber-700:oklch(51.1% .194 45.095);--color-amber-800:oklch(44.2% .169 45.052);--color-amber-900:oklch(39.5% .148 44.667);--color-amber-950:oklch(27.5% .119 44.8);--color-yellow-50:oklch(97.7% .013 89.113);--color-yellow-100:oklch(96.7% .026 89.325);--color-yellow-200:oklch(94.5% .056 88.831);--color-yellow-300:oklch(89.9% .103 87.081);--color-yellow-400:oklch(85.3% .155 86.033);--color-yellow-500:oklch(78.5% .177 84.443);--color-yellow-600:oklch(71.2% .176 75.722);--color-yellow-700:oklch(60.8% .172 60.716);--color-yellow-800:oklch(50.8% .151 57.237);--color-yellow-900:oklch(42.8% .135 54.037);--color-yellow-950:oklch(32.4% .112 51.68);--color-lime-50:oklch(98.6% .013 122.518);--color-lime-100:oklch(96.7% .027 123.069);--color-lime-200:oklch(94.1% .063 123.569);--color-lime-300:oklch(90.8% .108 124.164);--color-lime-400:oklch(85.3% .184 124.694);--color-lime-500:oklch(77.5% .215 125.053);--color-lime-600:oklch(71.4% .206 125.965);--color-lime-700:oklch(63.1% .195 127.299);--color-lime-800:oklch(52.2% .175 127.395);--color-lime-900:oklch(42.8% .154 126.661);--color-lime-950:oklch(28.1% .129 126.479);--color-green-50:oklch(97.8% .013 158.533);--color-green-100:oklch(94.8% .033 158.879);--color-green-200:oklch(91.7% .063 159.217);--color-green-300:oklch(86.3% .11 160.069);--color-green-400:oklch(77.8% .175 161.827);--color-green-500:oklch(71.4% .19 162.48);--color-green-600:oklch(62.9% .183 162.531);--color-green-700:oklch(53.2% .169 162.941);--color-green-800:oklch(44.2% .152 162.407);--color-green-900:oklch(38.5% .133 160.113);--color-green-950:oklch(30.3% .111 159.018);--color-emerald-50:oklch(97.9% .013 166.694);--color-emerald-100:oklch(95.1% .036 166.984);--color-emerald-200:oklch(91.4% .064 167.433);--color-emerald-300:oklch(86.2% .112 168.697);--color-emerald-400:oklch(79.2% .171 171.571);--color-emerald-500:oklch(70.5% .183 173.092);--color-emerald-600:oklch(60.7% .177 174.351);--color-emerald-700:oklch(53.7% .167 174.427);--color-emerald-800:oklch(45.3% .151 174.331);--color-emerald-900:oklch(39.2% .132 172.328);--color-emerald-950:oklch(28.4% .109 172.323);--color-teal-50:oklch(98.4% .014 181.712);--color-teal-100:oklch(95.8% .035 182.151);--color-teal-200:oklch(92.2% .063 182.403);--color-teal-300:oklch(86.8% .108 183.128);--color-teal-400:oklch(79.2% .162 185.033);--color-teal-500:oklch(70.9% .172 186.532);--color-teal-600:oklch(61.4% .166 187.435);--color-teal-700:oklch(53.3% .156 186.682);--color-teal-800:oklch(44.7% .141 186.422);--color-teal-900:oklch(39.4% .123 185.032);--color-teal-950:oklch(29.1% .101 185.074);--color-cyan-50:oklch(97.9% .013 203.532);--color-cyan-100:oklch(95.6% .035 204.167);--color-cyan-200:oklch(92.5% .062 205.042);--color-cyan-300:oklch(86.8% .108 206.291);--color-cyan-400:oklch(78.8% .159 207.429);--color-cyan-500:oklch(70.5% .169 207.683);--color-cyan-600:oklch(62.1% .161 207.413);--color-cyan-700:oklch(53.2% .15 206.686);--color-cyan-800:oklch(44.6% .135 205.504);--color-cyan-900:oklch(39.2% .119 202.594);--color-cyan-950:oklch(29.5% .098 203.143);--color-sky-50:oklch(97.4% .013 197.454);--color-sky-100:oklch(95.1% .036 197.377);--color-sky-200:oklch(91.5% .063 197.858);--color-sky-300:oklch(85.1% .112 200.507);--color-sky-400:oklch(76.5% .163 200.798);--color-sky-500:oklch(70.1% .172 200.673);--color-sky-600:oklch(59.2% .158 197.609);--color-sky-700:oklch(51.2% .146 197.444);--color-sky-800:oklch(43.5% .132 196.755);--color-sky-900:oklch(39.2% .117 195.95);--color-sky-950:oklch(30.4% .094 196.529);--color-blue-50:oklch(97.7% .013 221.528);--color-blue-100:oklch(94.3% .032 221.723);--color-blue-200:oklch(89.7% .06 223.049);--color-blue-300:oklch(82.8% .108 224.083);--color-blue-400:oklch(72.7% .163 224.923);--color-blue-500:oklch(62.2% .177 222.565);--color-blue-600:oklch(54.6% .163 222.881);--color-blue-700:oklch(48.1% .151 223.009);--color-blue-800:oklch(42.2% .133 223.128);--color-blue-900:oklch(37.5% .118 221.959);--color-blue-950:oklch(25.4% .093 220.176);--color-indigo-50:oklch(96.5% .012 249.524);--color-indigo-100:oklch(93.2% .034 250.041);--color-indigo-200:oklch(87.8% .064 253.413);--color-indigo-300:oklch(81.1% .111 256.152);--color-indigo-400:oklch(70.7% .163 256.712);--color-indigo-500:oklch(59.6% .17 256.854);--color-indigo-600:oklch(52.1% .159 258.024);--color-indigo-700:oklch(45.6% .148 257.469);--color-indigo-800:oklch(39.6% .131 256.194);--color-indigo-900:oklch(35.8% .116 255.611);--color-indigo-950:oklch(25.1% .091 254.938);--color-violet-50:oklch(97.3% .011 265.622);--color-violet-100:oklch(94.8% .03 266.484);--color-violet-200:oklch(90.6% .058 267.712);--color-violet-300:oklch(85.2% .108 269.046);--color-violet-400:oklch(76.2% .16 269.699);--color-violet-500:oklch(67.6% .162 270.178);--color-violet-600:oklch(58.9% .151 270.519);--color-violet-700:oklch(51.1% .141 269.174);--color-violet-800:oklch(43.4% .126 267.969);--color-violet-900:oklch(38.4% .112 266.744);--color-violet-950:oklch(26.8% .088 267.498);--color-purple-50:oklch(97.7% .014 285.97);--color-purple-100:oklch(95.2% .034 285.742);--color-purple-200:oklch(91.1% .063 286.558);--color-purple-300:oklch(85.6% .112 287.108);--color-purple-400:oklch(77.1% .17 287.37);--color-purple-500:oklch(68.7% .178 287.59);--color-purple-600:oklch(59.4% .166 287.626);--color-purple-700:oklch(51.3% .155 286.874);--color-purple-800:oklch(43.6% .139 285.818);--color-purple-900:oklch(38.2% .122 284.414);--color-purple-950:oklch(26.8% .096 283.877);--color-fuchsia-50:oklch(98.1% .015 299.117);--color-fuchsia-100:oklch(96.1% .035 300.001);--color-fuchsia-200:oklch(91.9% .063 301.402);--color-fuchsia-300:oklch(86.6% .112 303.096);--color-fuchsia-400:oklch(78.4% .164 304.161);--color-fuchsia-500:oklch(70.3% .172 304.671);--color-fuchsia-600:oklch(61.1% .161 304.703);--color-fuchsia-700:oklch(53.1% .15 304.092);--color-fuchsia-800:oklch(45.3% .134 303.359);--color-fuchsia-900:oklch(40.2% .119 302.433);--color-fuchsia-950:oklch(28.7% .094 303.192);--color-pink-50:oklch(98.1% .014 329.874);--color-pink-100:oklch(96.3% .034 329.539);--color-pink-200:oklch(92.9% .062 329.285);--color-pink-300:oklch(87.8% .108 329.703);--color-pink-400:oklch(79.9% .158 329.565);--color-pink-500:oklch(70.4% .163 328.666);--color-pink-600:oklch(61.2% .151 327.426);--color-pink-700:oklch(53.3% .141 327.212);--color-pink-800:oklch(44.9% .126 326.773);--color-pink-900:oklch(39.6% .112 325.943);--color-pink-950:oklch(28.7% .091 325.995);--color-rose-50:oklch(97.2% .013 355.047);--color-rose-100:oklch(95.1% .032 355.071);--color-rose-200:oklch(91.4% .058 355.305);--color-rose-300:oklch(85.6% .107 355.911);--color-rose-400:oklch(77.5% .159 355.705);--color-rose-500:oklch(69.3% .163 354.601);--color-rose-600:oklch(59.9% .151 354.085);--color-rose-700:oklch(51.6% .141 353.96);--color-rose-800:oklch(43.9% .125 353.942);--color-rose-900:oklch(38.8% .111 353.523);--color-rose-950:oklch(27.9% .09 354.002);--color-stone-50:oklch(97.7% .014 41.516);--color-stone-100:oklch(95.2% .025 41.131);--color-stone-200:oklch(91% .041 41.311);--color-stone-300:oklch(85% .068 41.25);--color-stone-400:oklch(75.6% .101 41.161);--color-stone-500:oklch(67.1% .095 41.149);--color-stone-600:oklch(60.6% .095 41.111);--color-stone-700:oklch(52.9% .086 41.056);--color-stone-800:oklch(44.6% .075 40.835);--color-stone-900:oklch(39.4% .067 41.095);--color-stone-950:oklch(22.9% .058 41.377);--color-neutral-50:oklch(98.5% .014 0);--color-neutral-100:oklch(97.1% .013 0);--color-neutral-200:oklch(92.5% .013 0);--color-neutral-300:oklch(87% .013 0);--color-neutral-400:oklch(70.5% .01 0);--color-neutral-500:oklch(55.4% .009 0);--color-neutral-600:oklch(45.4% .009 0);--color-neutral-700:oklch(37.5% .009 0);--color-neutral-800:oklch(28.2% .009 0);--color-neutral-900:oklch(21.5% .009 0);--color-neutral-950:oklch(10.2% .009 0);--color-zinc-50:oklch(98.5% .013 285.823);--color-zinc-100:oklch(96.7% .026 285.823);--color-zinc-200:oklch(93.5% .044 285.823);--color-zinc-300:oklch(87.2% .073 285.823);--color-zinc-400:oklch(75.3% .102 285.823);--color-zinc-500:oklch(63.9% .09 285.823);--color-zinc-600:oklch(55.6% .086 285.823);--color-zinc-700:oklch(45.9% .078 285.823);--color-zinc-800:oklch(37.1% .065 285.823);--color-zinc-900:oklch(31.9% .058 285.823);--color-zinc-950:oklch(16% .044 285.631);--color-gray-50:oklch(98.5% .013 278.071);--color-gray-100:oklch(96.7% .026 278.071);--color-gray-200:oklch(93.5% .044 278.071);--color-gray-300:oklch(87.2% .073 278.071);--color-gray-400:oklch(75.3% .102 278.071);--color-gray-500:oklch(63.9% .09 278.071);--color-gray-600:oklch(55.6% .086 278.071);--color-gray-700:oklch(45.9% .078 278.071);--color-gray-800:oklch(37.1% .065 278.071);--color-gray-900:oklch(31.9% .058 278.071);--color-gray-950:oklch(16% .044 278.071);--breakpoint-sm:640px;--breakpoint-md:768px;--breakpoint-lg:1024px;--breakpoint-xl:1280px;--breakpoint-2xl:1536px;--container-18:450px;--container-20:500px;--container-22:550px;--container-24:600px;--container-26:650px;--container-28:700px;--container-30:750px;--container-32:800px;--container-34:850px;--container-36:900px;--container-38:950px;--container-40:1000px;--container-42:1050px;--container-44:1100px;--container-46:1150px;--container-48:1200px;--container-50:1250px;--container-52:1300px;--container-54:1350px;--container-56:1400px;--container-58:1450px;--container-60:1500px;--container-64:1600px;--container-68:1700px;--container-72:1800px;--container-76:1900px;--container-80:2000px;--container-84:2100px;--container-88:2200px;--container-92:2300px;--container-96:2400px;--spacing-18:4.5rem;--spacing-22:5.5rem;--spacing-26:6.5rem;--spacing-30:7.5rem;--spacing-34:8.5rem;--spacing-38:9.5rem;--spacing-42:10.5rem;--spacing-46:11.5rem;--spacing-50:12.5rem;--spacing-54:13.5rem;--spacing-58:14.5rem;--spacing-62:15.5rem;--spacing-66:16.5rem;--spacing-70:17.5rem;--spacing-74:18.5rem;--spacing-78:19.5rem;--spacing-82:20.5rem;--spacing-86:21.5rem;--spacing-90:22.5rem;--spacing-94:23.5rem;--radius-none:0px;--radius-sm:0.1875rem;--radius-md:0.375rem;--radius-lg:0.75rem;--radius-xl:1rem;--radius-2xl:1.5rem;--radius-3xl:2rem;--radius-4xl:3rem;--radius-5xl:4rem;--radius-full:9999px;--radius-inset-sm:inset 0.125rem 0.125rem 0.125rem -0.125rem;--radius-inset-md:inset 0.25rem 0.25rem 0.25rem -0.25rem;--radius-inset-lg:inset 0.5rem 0.5rem 0.5rem -0.5rem;--radius-inset-xl:inset 1rem 1rem 1rem -1rem;--shadow-none:0 0 #0000;--shadow-sm:0 1px 2px 0 rgb(0 0 0 / 0.05);--shadow-md:0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);--shadow-lg:0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);--shadow-xl:0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);--shadow-2xl:0 25px 50px -12px rgb(0 0 0 / 0.25);--shadow-color:0 5px 15px 0 rgba(0,0,0,0.1);--shadow-inner:inset 0 2px 4px 0 rgb(0 0 0 / 0.05);--shadow-dark-lg:0 0 15px rgba(0,0,0,0.3);--shadow-dark-md:0 4px 6px rgba(0,0,0,0.2);--shadow-dark-sm:0 2px 4px rgba(0,0,0,0.15);--shadow-dark-xs:0 1px 2px rgba(0,0,0,0.1);--shadow-dark-none:0 0 rgba(0,0,0,0);--shadow-none:0 0 #0000;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem;--text-9xl:5rem}}@layer utilities{.\!container{width:100% !important}.container{width:100%;margin-inline:auto;padding-inline:1.5rem}.\@sm\:container{padding-inline:1.5rem}.\@md\:container{padding-inline:2rem}.\@lg\:container{padding-inline:2rem}.\@xl\:container{padding-inline:2rem}.\@2xl\:container{padding-inline:2rem}@media (min-width:640px){.container{max-width:640px}}@media (min-width:768px){.container{max-width:768px}}@media (min-width:1024px){.container{max-width:1024px}}@media (min-width:1280px){.container{max-width:1280px}}@media (min-width:1536px){.container{max-width:1536px}}@media (min-width:640px){.\!container{max-width:640px !important}.container{max-width:640px}}@media (min-width:768px){.\!container{max-width:768px !important}.container{max-width:768px}}@media (min-width:1024px){.\!container{max-width:1024px !important}.container{max-width:1024px}}@media (min-width:1280px){.\!container{max-width:1280px !important}.container{max-width:1280px}}@media (min-width:1536px){.\!container{max-width:1536px !important}.container{max-width:1536px}}.sr-only{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border-width:0}.pointer-events-none{pointer-events:none}.visible{visibility:visible}.invisible{visibility:hidden}.collapse{visibility:collapse}.static{position:static}.fixed{position:fixed}.absolute{position:absolute}.relative{position:relative}.sticky{position:sticky}.inset-0{inset:0}.inset-x-0{inset-inline-start:0;inset-inline-end:0}.inset-y-0{top:0;bottom:0}.start-0{inset-inline-start:0}.end-0{inset-inline-end:0}.top-0{top:0}.bottom-0{bottom:0}.z-10{z-index:10}.z-20{z-index:20}.z-30{z-index:30}.z-40{z-index:40}.z-50{z-index:50}.z-\[100\]{z-index:100}.z-\[9999\]{z-index:9999}.order-1{order:1}.order-2{order:2}.order-3{order:3}.order-4{order:4}.order-5{order:5}.order-6{order:6}.order-7{order:7}.order-8{order:8}.order-9{order:9}.order-10{order:10}.order-11{order:11}.order-12{order:12}.order-first{order:-9999}.order-last{order:9999}.col-auto{grid-column:auto}.col-span-1{grid-column:span 1/span 1}.col-span-2{grid-column:span 2/span 2}.col-span-3{grid-column:span 3/span 3}.col-span-4{grid-column:span 4/span 4}.col-span-5{grid-column:span 5/span 5}.col-span-6{grid-column:span 6/span 6}.col-span-7{grid-column:span 7/span 7}.col-span-8{grid-column:span 8/span 8}.col-span-9{grid-column:span 9/span 9}.col-span-10{grid-column:span 10/span 10}.col-span-11{grid-column:span 11/span 11}.col-span-12{grid-column:span 12/span 12}.col-start-1{grid-column-start:1}.col-start-2{grid-column-start:2}.col-start-3{grid-column-start:3}.col-start-4{grid-column-start:4}.col-start-5{grid-column-start:5}.col-start-6{grid-column-start:6}.col-start-7{grid-column-start:7}.col-start-8{grid-column-start:8}.col-start-9{grid-column-start:9}.col-start-10{grid-column-start:10}.col-start-11{grid-column-start:11}.col-start-12{grid-column-start:12}.col-start-13{grid-column-start:13}.col-end-1{grid-column-end:1}.col-end-2{grid-column-end:2}.col-end-3{grid-column-end:3}.col-end-4{grid-column-end:4}.col-end-5{grid-column-end:5}.col-end-6{grid-column-end:6}.col-end-12{grid-column-end:12}.row-auto{grid-row:auto}.row-span-1{grid-row:span 1/span 1}.row-span-2{grid-row:span 2/span 2}.row-span-3{grid-row:span 3/span 3}.m-0{margin:0}.m-1{margin:0.25rem}.m-2{margin:0.5rem}.m-3{margin:0.75rem}.m-4{margin:1rem}.m-5{margin:1.25rem}.m-6{margin:1.5rem}.m-8{margin:2rem}.m-auto{margin:auto}.m-none{margin:0}.mx-auto{margin-inline:auto}.my-4{margin-block:1rem}.my-8{margin-block:2rem}.my-12{margin-block:3rem}.my-16{margin-block:4rem}.mt-1{ margin-top:0.25rem}.mt-2{ margin-top:0.5rem}.mt-4{margin-top:1rem}.mt-6{margin-top:1.5rem}.mt-8{margin-top:2rem}.mt-10{margin-top:2.5rem}.mt-12{margin-top:3rem}.mt-16{margin-top:4rem}.mt-20{margin-top:5rem}.mt-24{margin-top:6rem}.mt-32{margin-top:8rem}.mb-0{margin-bottom:0}.mb-1{margin-bottom:0.25rem}.mb-2{margin-bottom:0.5rem}.mb-3{margin-bottom:0.75rem}.mb-4{margin-bottom:1rem}.mb-6{margin-bottom:1.5rem}.mb-8{margin-bottom:2rem}.mb-12{margin-bottom:3rem}.mb-16{margin-bottom:4rem}.ml-0{margin-inline-start:0}.ml-1{margin-inline-start:0.25rem}.ml-2{margin-inline-start:0.5rem}.ml-3{margin-inline-start:0.75rem}.ml-4{margin-inline-start:1rem}.ml-auto{margin-inline-start:auto}.mr-0{margin-inline-end:0}.mr-1{margin-inline-end:0.25rem}.mr-2{margin-inline-end:0.5rem}.mr-3{margin-inline-end:0.75rem}.mr-4{margin-inline-end:1rem}.mr-auto{margin-inline-end:auto}.ms-0{margin-inline-start:0}.ms-1{margin-inline-start:0.25rem}.ms-2{margin-inline-start:0.5rem}.ms-3{margin-inline-start:0.75rem}.ms-4{margin-inline-start:1rem}.ms-6{margin-inline-start:1.5rem}.ms-8{margin-inline-start:2rem}.ms-auto{margin-inline-start:auto}.me-0{margin-inline-end:0}.me-1{margin-inline-end:0.25rem}.me-2{margin-inline-end:0.5rem}.me-3{margin-inline-end:0.75rem}.me-4{margin-inline-end:1rem}.me-6{margin-inline-end:1.5rem}.me-auto{margin-inline-end:auto}.space-y-1>:not([hidden])~:not([hidden]){--tw-space-y-reverse:0;margin-block-start:calc(0.25rem * calc(1 - var(--tw-space-y-reverse)));margin-block-end:calc(0.25rem * var(--tw-space-y-reverse))}.space-y-2>:not([hidden])~:not([hidden]){--tw-space-y-reverse:0;margin-block-start:calc(0.5rem * calc(1 - var(--tw-space-y-reverse)));margin-block-end:calc(0.5rem * var(--tw-space-y-reverse))}.space-y-3>:not([hidden])~:not([hidden]){--tw-space-y-reverse:0;margin-block-start:calc(0.75rem * calc(1 - var(--tw-space-y-reverse)));margin-block-end:calc(0.75rem * var(--tw-space-y-reverse))}.space-y-4>:not([hidden])~:not([hidden]){--tw-space-y-reverse:0;margin-block-start:calc(1rem * calc(1 - var(--tw-space-y-reverse)));margin-block-end:calc(1rem * var(--tw-space-y-reverse))}.space-y-6>:not([hidden])~:not([hidden]){--tw-space-y-reverse:0;margin-block-start:calc(1.5rem * calc(1 - var(--tw-space-y-reverse)));margin-block-end:calc(1.5rem * var(--tw-space-y-reverse))}.space-y-8>:not([hidden])~:not([hidden]){--tw-space-y-reverse:0;margin-block-start:calc(2rem * calc(1 - var(--tw-space-y-reverse)));margin-block-end:calc(2rem * var(--tw-space-y-reverse))}.space-y-12>:not([hidden])~:not([hidden]){--tw-space-y-reverse:0;margin-block-start:calc(3rem * calc(1 - var(--tw-space-y-reverse)));margin-block-end:calc(3rem * var(--tw-space-y-reverse))}.space-y-16>:not([hidden])~:not([hidden]){--tw-space-y-reverse:0;margin-block-start:calc(4rem * calc(1 - var(--tw-space-y-reverse)));margin-block-end:calc(4rem * var(--tw-space-y-reverse))}.space-y-20>:not([hidden])~:not([hidden]){--tw-space-y-reverse:0;margin-block-start:calc(5rem * calc(1 -var(--tw-space-y-reverse)));margin-block-end:calc(5rem * var(--tw-space-y-reverse))}.space-x-2>:not([hidden])~:not([hidden]){--tw-space-x-reverse:0;margin-inline-start:calc(0.5rem * calc(1 - var(--tw-space-x-reverse)));margin-inline-end:calc(0.5rem * var(--tw-space-x-reverse))}.space-x-3>:not([hidden])~:not([hidden]){--tw-space-x-reverse:0;margin-inline-start:calc(0.75rem * calc(1 - var(--tw-space-x-reverse)));margin-inline-end:calc(0.75rem * var(--tw-space-x-reverse))}.space-x-4>:not([hidden])~:not([hidden]){--tw-space-x-reverse:0;margin-inline-start:calc(1rem * calc(1 - var(--tw-space-x-reverse)));margin-inline-end:calc(1rem * var(--tw-space-x-reverse))}.space-x-6>:not([hidden])~:not([hidden]){--tw-space-x-reverse:0;margin-inline-start:calc(1.5rem * calc(1 - var(--tw-space-x-reverse)));margin-inline-end:calc(1.5rem * var(--tw-space-x-reverse))}.space-x-8>:not([hidden])~:not([hidden]){--tw-space-x-reverse:0;margin-inline-start:calc(2rem * calc(1 - var(--tw-space-x-reverse)));margin-line:calc(2rem * var(--tw-space-x-reverse))}.space-x-reverse>*:not([hidden])~:not([hidden]){--tw-space-x-reverse:1}.space-y-reverse>*:not([hidden])~:not([hidden]){--tw-space-y-reverse:1}.divide-y>:not([hidden])~:not([hidden]){--tw-divide-y-reverse:0;border-block-start-width:calc(1px * calc(1 - var(--tw-divide-y-reverse)));border-block-end-width:calc(1px * var(--tw-divide-y-reverse))}.divide-x>:not([hidden])~:not([hidden]){--tw-divide-x-reverse:0;border-inline-start-width:calc(1px * calc(1 - var(--tw-divide-x-reverse)));border-inline-end-width:calc(1px * var(--tw-divide-x-reverse))}.divide-y-reverse>*:not([hidden])~:not([hidden]){--tw-divide-y-reverse:1}.divide-x-reverse>*:not([hidden])~:not([hidden]){--tw-divide-x-reverse:1}.divide-gray-100>:not([hidden])~:not([hidden]){border-color:oklch(97.1% .013 0)}.divide-gray-200>:not([hidden])~:not([hidden]){border-color:oklch(92.5% .013 0)}.divide-gray-700>:not([hidden])~:not([hidden]){border-color:oklch(37.5% .009 0)}.divide-gray-800>:not([hidden])~:not([hidden]){border-color:oklch(28.2% .009 0)}.self-start{align-self:flex-start}.self-center{align-self:center}.self-stretch{align-self:stretch}.justify-start{justify-content:flex-start}.justify-end{justify-content:flex-end}.justify-center{justify-content:center}.justify-between{justify-content:space-between}.justify-around{justify-content:space-around}.justify-items-start{justify-items:start}.justify-items-center{justify-items:center}.justify-items-stretch{justify-items:stretch}.items-start{align-items:flex-start}.items-end{align-items:flex-end}.items-center{align-items:center}.items-baseline{align-items:baseline}.items-stretch{align-items:stretch}.content-start{align-content:flex-start}.content-end{align-content:flex-end}.content-center{align-content:center}.content-between{align-content:space-between}.content-around{align-content:space-around}.content-baseline{align-content:baseline}.flex-1{flex:1 1 0%}.flex-auto{flex:1 1 auto}.flex-initial{flex:0 1 auto}.flex-none{flex:none}.flex-grow{flex-grow:1}.flex-grow-0{flex-grow:0}.flex-shrink-0{flex-shrink:0}.flex-shrink{flex-shrink:1}.flex-wrap{flex-wrap:wrap}.flex-wrap-reverse{flex-wrap:wrap-reverse}.flex-nowrap{flex-wrap:nowrap}.place-self-start{place-self:start}.place-self-end{place-self:end}.place-self-center{place-self:center}.place-self-stretch{place-self:stretch}.place-items-start{place-items:start}.place-items-end{place-items:end}.place-items-center{place-items:center}.place-items-stretch{place-items:stretch}.place-content-start{place-content:start}.place-content-end{place-content:end}.place-content-center{place-content:center}.place-content-between{place-content:space-between}.place-content-around{place-content:space-around}.place-content-stretch{place-content:stretch}.p-1{padding:0.25rem}.p-2{padding:0.5rem}.p-3{padding:0.75rem}.p-4{padding:1rem}.p-5{padding:1.25rem}.p-6{padding:1.5rem}.p-8{padding:2rem}.p-10{padding:2.5rem}.p-12{padding:3rem}.p-16{padding:4rem}.p-20{padding:5rem}.px-2{padding-inline:0.5rem}.px-3{padding-inline:0.75rem}.px-4{padding-inline:1rem}.px-5{padding-inline:1.25rem}.px-6{padding-inline:1.5rem}.px-8{padding-inline:2rem}.px-12{padding-inline:3rem}.px-16{padding-inline:4rem}.py-1{padding-block:0.25rem}.py-2{padding-block:0.5rem}.py-3{padding-block:0.75rem}.py-4{padding-block:1rem}.py-5{padding-block:1.25rem}.py-6{padding-block:1.5rem}.py-8{padding-block:2rem}.py-10{padding-block:2.5rem}.py-12{padding-block:3rem}.py-16{padding-block:4rem}.py-20{padding-block:5rem}.py-24{padding-block:6rem}.pt-4{padding-top:1rem}.pt-6{padding-top:1.5rem}.pt-8{padding-top:2rem}.pt-12{padding-top:3rem}.pt-16{padding-top:4rem}.pt-20{padding-top:5rem}.pb-4{padding-bottom:1rem}.pb-6{padding-bottom:1.5rem}.pb-8{padding-bottom:2rem}.pb-12{padding-bottom:3rem}.pb-16{padding-bottom:4rem}.pb-20{padding-bottom:5rem}.ps-4{padding-inline-start:1rem}.ps-6{padding-inline-start:1.5rem}.ps-8{padding-inline-start:2rem}.pe-4{padding-inline-end:1rem}.pe-6{padding-inline-end:1.5rem}.pe-8{padding-inline-end:2rem}.text-left{text-align:left}.text-center{text-align:center}.text-right{text-align:right}.text-justify{text-align:justify}.text-start{text-align:start}.text-end{text-align:end}.font-sans{font-family:ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji"}.font-serif{font-family:ui-serif, Georgia, Cambria, "Times New Roman", Times, serif}.font-mono{font-family:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace}.text-xs{font-size:0.75rem;line-height:1rem}.text-sm{font-size:0.875rem;line-height:1.25rem}.text-base{font-size:1rem;line-height:1.5rem}.text-lg{font-size:1.125rem;line-height:1.75rem}.text-xl{font-size:1.25rem;line-height:1.75rem}.text-2xl{font-size:1.5rem;line-height:2rem}.text-3xl{font-size:1.875rem;line-height:2.25rem}.text-4xl{font-size:2.25rem;line-height:2.5rem}.text-5xl{font-size:3rem;line-height:1}.text-6xl{font-size:3.75rem;line-height:1}.text-7xl{font-size:4.5rem;line-height:1}.text-8xl{font-size:6rem;line-height:1}.font-normal{font-weight:400}.font-medium{font-weight:500}.font-semibold{font-weight:600}.font-bold{font-weight:700}.font-extrabold{font-weight:800}.uppercase{text-transform:uppercase}.lowercase{text-transform:lowercase}.capitalize{text-transform:capitalize}.normal-case{text-transform:none}.italic{font-style:italic}.not-italic{font-style:normal}.leading-none{line-height:1}.leading-tight{line-height:1.25}.leading-snug{line-height:1.375}.leading-normal{line-height:1.5}.leading-relaxed{line-height:1.625}.leading-loose{line-height:2}.tracking-tight{letter-spacing:-0.025em}.tracking-normal{letter-spacing:0}.tracking-wide{letter-spacing:0.025em}.tracking-wider{letter-spacing:0.05em}.tracking-widest{letter-spacing:0.1em}.text-transparent{color:transparent}.text-current{color:currentColor}.text-inherit{color:inherit}.text-black{color:oklch(21.5% .009 0)}.text-white{color:oklch(100% 0 0)}.text-slate-50{color:oklch(98.5% .013 278.071)}.text-slate-100{color:oklch(96.7% .026 278.071)}.text-slate-200{color:oklch(93.5% .044 278.071)}.text-slate-300{color:oklch(87.2% .073 278.071)}.text-slate-400{color:oklch(75.3% .102 278.071)}.text-slate-500{color:oklch(63.9% .09 278.071)}.text-slate-600{color:oklch(55.6% .086 278.071)}.text-slate-700{color:oklch(45.9% .078 278.071)}.text-slate-800{color:oklch(37.1% .065 278.071)}.text-slate-900{color:oklch(31.9% .058 278.071)}.text-slate-950{color:oklch(16% .044 278.071)}.text-gray-50{color:oklch(98.5% .013 278.071)}.text-gray-100{color:oklch(96.7% .026 278.071)}.text-gray-200{color:oklch(93.5% .044 278.071)}.text-gray-300{color:oklch(87.2% .073 278.071)}.text-gray-400{color:oklch(75.3% .102 278.071)}.text-gray-500{color:oklch(63.9% .09 278.071)}.text-gray-600{color:oklch(55.6% .086 278.071)}.text-gray-700{color:oklch(45.9% .078 278.071)}.text-gray-800{color:oklch(37.1% .065 278.071)}.text-gray-900{color:oklch(31.9% .058 278.071)}.text-gray-950{color:oklch(16% .044 278.071)}.text-zinc-50{color:oklch(98.5% .013 285.823)}.text-zinc-100{color:oklch(96.7% .026 285.823)}.text-zinc-200{color:oklch(93.5% .044 285.823)}.text-zinc-300{color:oklch(87.2% .073 285.823)}.text-zinc-400{color:oklch(75.3% .102 285.823)}.text-zinc-500{color:oklch(63.9% .09 285.823)}.text-zinc-600{color:oklch(55.6% .086 285.823)}.text-zinc-700{color:oklch(45.9% .078 285.823)}.text-zinc-800{color:oklch(37.1% .065 285.823)}.text-zinc-900{color:oklch(31.9% .058 285.823)}.text-zinc-950{color:oklch(16% .044 285.631)}.text-neutral-50{color:oklch(98.5% .014 0)}.text-neutral-100{color:oklch(97.1% .013 0)}.text-neutral-200{color:oklch(92.5% .013 0)}.text-neutral-300{color:oklch(87% .013 0)}.text-neutral-400{color:oklch(70.5% .01 0)}.text-neutral-500{color:oklch(55.4% .009 0)}.text-neutral-600{color:oklch(45.4% .009 0)}.text-neutral-700{color:oklch(37.5% .009 0)}.text-neutral-800{color:oklch(28.2% .009 0)}.text-neutral-900{color:oklch(21.5% .009 0)}.text-neutral-950{color:oklch(10.2% .009 0)}.text-red-50{color:oklch(97.1% .013 17.38)}.text-red-100{color:oklch(93.6% .032 17.717)}.text-red-200{color:oklch(88.5% .062 18.334)}.text-red-300{color:oklch(80.8% .114 19.571)}.text-red-400{color:oklch(70.4% .191 22.216)}.text-red-500{color:oklch(63.7% .237 25.331)}.text-red-600{color:oklch(57.7% .245 27.325)}.text-red-700{color:oklch(50.5% .213 27.518)}.text-red-800{color:oklch(44.4% .158 27.325)}.text-red-900{color:oklch(39.5% .126 27.325)}.text-red-950{color:oklch(30.8% .114 28.199)}.text-orange-50{color:oklch(97.7% .026 38.326)}.text-orange-100{color:oklch(94.6% .052 41.116)}.text-orange-200{color: Kompetisi@layer components{.btn{display:inline-flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.75rem 1.5rem;font-size:0.875rem;font-weight:600;border-radius:0.5rem;transition:all 0.2s}.btn-primary{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:white}.btn-primary:hover{transform:translateY(-2px);box-shadow:0 10px 20px rgba(102,126,234,0.4)}.btn-secondary{background:linear-gradient(135deg,#f093fb 0%,#f5576c 100%);color:white}.btn-secondary:hover{transform:translateY(-2px);box-shadow:0 10px 20px rgba(240,147,251,0.4)}.btn-warning{background:linear-gradient(135deg,#f6d365 0%,#fda085 100%);color:#1b1b18}.btn-warning:hover{transform:translateY(-2px);box-shadow:0 10px 20px rgba(246,211,101,0.4)}.card{background:white;border-radius:1rem;box-shadow:0 10px 30px rgba(0,0,0,0.1);padding:2rem}.card:hover{transform:translateY(-5px);box-shadow:0 20px 40px rgba(0,0,0,0.15)}.hero-gradient{background:linear-gradient(135deg,#667eea 0%,#764ba2 50%,#f093fb 100%)}.feature-card{background:white;border-radius:1rem;padding:1.5rem;box-shadow:0 4px 6px rgba(0,0,0,0.05);transition:all 0.3s}.feature-card:hover{transform:translateY(-5px);box-shadow:0 10px 20px rgba(0,0,0,0.1)}.stat-card{background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);border-radius:1rem;padding:1.5rem;color:white;text-align:center}}@layer utilities{text-indent-0{text-indent:0}.box-decoration-clone{-webkit-box-decoration-break:clone;box-decoration-break:clone}.box-decoration-slice{-webkit-box-decoration-break:slice;box-decoration-break:slice}.break-normal{overflow-wrap:normal;word-break:normal}.break-words{overflow-wrap:break-word}.break-all{word-break:break-all}.rounded-none{border-radius:0}.rounded-sm{border-radius:0.1875rem}.rounded-md{border-radius:0.375rem}.rounded-lg{border-radius:0.75rem}.rounded-xl{border-radius:1rem}.rounded-2xl{border-radius:1.5rem}.rounded-3xl{border-radius:2rem}.rounded-full{border-radius:9999px}.rounded-t-none{border-top-left-radius:0;border-top-right-radius:0}.rounded-t-sm{border-top-left-radius:0.1875rem;border-top-right-radius:0.1875rem}.rounded-t-md{border-top-left-radius:0.375rem;border-top-right-radius:0.375rem}.rounded-t-lg{border-top-left-radius:0.75rem;border-top-right-radius:0.75rem}.rounded-t-xl{border-top-left-radius:1rem;border-top-right-radius:1rem}.rounded-t-2xl{border-top-left-radius:1.5rem;border-top-right-radius:1.5rem}.rounded-t-3xl{border-top-left-radius:2rem;border-top-right-radius:2rem}.rounded-t-full{border-top-left-radius:9999px;border-top-right-radius:9999px}.rounded-b-none{border-bottom-left-radius:0;border-bottom-right-radius:0}.rounded-b-sm{border-bottom-left-radius:0.1875rem;border-bottom-right-radius:0.1875rem}.rounded-b-md{border-bottom-left-radius:0.375rem;border-bottom-right-radius:0.375rem}.rounded-b-lg{border-bottom-left-radius:0.75rem;border-bottom-right-radius:0.75rem}.rounded-b-xl{border-bottom-left-radius:1rem;border-bottom-right-radius:1rem}.rounded-b-2xl{border-bottom-left-radius:1.5rem;border-bottom-right-radius:1.5rem}.rounded-b-3xl{border-bottom-left-radius:2rem;border-bottom-right-radius:2rem}.rounded-full{border-radius:9999px}.rounded-s-none{border-start-start-radius:0;border-end-start-radius:0}.rounded-s-sm{border-start-start-radius:0.1875rem;border-end-start-radius:0.1875rem}.rounded-s-md{border-start-start-radius:0.375rem;border-end-start-radius:0.375rem}.rounded-s-lg{border-start-start-radius:0.75rem;border-end-start-radius:0.75rem}.rounded-s-xl{border-start-start-radius:1rem;border-end-start-radius:1rem}.rounded-s-2xl{border-start-start-radius:1.5rem;border-end-start-radius:1.5rem}.rounded-s-3xl{border-start-start-radius:2rem;border-end-start-radius:2rem}.rounded-s-full{border-start-start-radius:9999px;border-end-start-radius:9999px}.rounded-e-none{border-end-end-radius:0;border-start-end-radius:0}.rounded-e-sm{border-end-end-radius:0.1875rem;border-start-end-radius:0.1875rem}.rounded-e-md{border-end-end-radius:0.375rem;border-start-end-radius:0.375rem}.rounded-e-lg{border-end-end-radius:0.75rem;border-start-end-radius:0.75rem}.rounded-e-xl{border-end-end-radius:1rem;border-start-end-radius:1rem}.rounded-e-2xl{border-end-end-radius:1.5rem;border-start-end-radius:1.5rem}.rounded-e-3xl{border-end-end-radius:2rem;border-start-end-radius:2rem}.rounded-e-full{border-end-end-radius:9999px;border-start-end-radius:9999px}.rounded-tl-none{border-top-left-radius:0}.rounded-tl-sm{border-top-left-radius:0.1875rem}.rounded-tl-md{border-top-left-radius:0.375rem}.rounded-tl-lg{border-top-left-radius:0.75rem}.rounded-tl-xl{border-top-left-radius:1rem}.rounded-tl-2xl{border-top-left-radius:1.5rem}.rounded-tl-3xl{border-top-left-radius:2rem}.rounded-tl-full{border-top-left-radius:9999px}.rounded-tr-none{border-top-right-radius:0}.rounded-tr-sm{border-top-right-radius:0.1875rem}.rounded-tr-md{border-top-right-radius:0.375rem}.rounded-tr-lg{border-top-right-radius:0.75rem}.rounded-tr-xl{border-top-right-radius:1rem}.rounded-tr-2xl{border-top-right-radius:1.5rem}.rounded-tr-3xl{border-top-right-radius:2rem}.rounded-tr-full{border-top-right-radius:9999px}.rounded-bl-none{border-bottom-left-radius:0}.rounded-bl-sm{border-bottom-left-radius:0.1875rem}.rounded-bl-md{border-bottom-left-radius:0.375rem}.rounded-bl-lg{border-bottom-left-radius:0.APP_NAME=FFBG Samarindarem}.rounded-bl-xl{border-bottom-left-radius:1rem}.rounded-bl-2xl{border-bottom-left-radius:1.5rem}.rounded-bl-3xl{border-bottom-left-radius:2rem}.rounded-bl-full{border-bottom-left-radius:9999px}.rounded-br-none{border-bottom-right-radius:0}.rounded-br-sm{border-bottom-right-radius:0.1875rem}.rounded-br-md{border-bottom-right-radius:0.375rem}.rounded-br-lg{border-bottom-right-radius:0.75rem}.rounded-br-xl{border-bottom-right-radius:1rem}.rounded-br-2xl{border-bottom-right-radius:1.5rem}.rounded-br-3xl{border-bottom-right-radius:2rem}.rounded-br-full{border-bottom-right-radius:9999px}.border{border-width:1px}.border-0{border-width:0px}.border-2{border-width:2px}.border-4{border-width:4px}.border-8{border-width:8px}.border-t{border-block-start-width:1px}.border-t-0{border-block-start-width:0px}.border-t-2{border-block-start-width:2px}.border-t-4{border-block-start-width:4px}.border-t-8{border-block-start-width:8px}.border-b{border-block-end-width:1px}.border-b-0{border-block-end-width:0px}.border-b-2{border-block-end-width:2px}.border-b-4{border-block-end-width:4px}.border-b-8{border-block-end-width:8px}.border-l{border-inline-start-width:1px}.border-l-0{border-inline-start-width:0px}.border-l-2{border-inline-start-width:2px}.border-l-4{border-inline-start-width: Kompetisi
            </style>
        @endif
    </head>
    <body class="bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 min-h-screen">
        <div class="min-h-screen">
            <!-- Header -->
            <header class="bg-white/80 backdrop-blur-md shadow-lg sticky top-0 z-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between items-center h-16">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl flex items-center justify-center">
                                <span class="text-white font-bold text-lg">F</span>
                            </div>
                            <span class="text-2xl font-bold bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">FFBG Samarinda</span>
                        </div>
                        <nav class="hidden md:flex items-center gap-6">
                            <a href="#beranda" class="text-gray-700 hover:text-purple-600 font-medium transition">Beranda</a>
                            <a href="#turnamen" class="text-gray-700 hover:text-purple-600 font-medium transition">Turnamen</a>
                            <a href="#tentang" class="text-gray-700 hover:text-purple-600 font-medium transition">Tentang</a>
                        </nav>
                        <div class="flex items-center gap-3">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-5 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg font-medium hover:shadow-lg hover:scale-105 transition">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="px-5 py-2 text-purple-600 font-medium hover:bg-purple-50 rounded-lg transition">
                                    Login
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-5 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-lg font-medium hover:shadow-lg hover:scale-105 transition">
                                        Daftar
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </header>

            <!-- Hero Section -->
            <section id="beranda" class="relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-r from-purple-600/20 to-indigo-600/20"></div>
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative">
                    <div class="grid lg:grid-cols-2 gap-12 items-center">
                        <div class="space-y-6">
                            <div class="inline-flex items-center gap-2 px-4 py-2 bg-purple-100 rounded-full">
                                <span class="w-2 h-2 bg-purple-600 rounded-full animate-pulse"></span>
                                <span class="text-purple-700 font-medium text-sm">Forum FFBG Samarinda</span>
                            </div>
                            <h1 class="text-5xl lg:text-6xl font-bold text-gray-900 leading-tight">
                                Arena Kompetisi
                                <span class="bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">E-Sports</span>
                                <br>Terbesar di Samarinda
                            </h1>
                            <p class="text-xl text-gray-600 max-w-lg">
                                Bergabung dengan komunitas gamer Samarinda! Ikuti tournament, buat tim, dan raih prestasi bersama.
                            </p>
                            <div class="flex flex-wrap gap-4">
                                <a href="#turnamen" class="px-8 py-4 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl font-semibold text-lg hover:shadow-xl hover:scale-105 transition">
                                    Lihat Turnamen
                                </a>
                                <a href="#tentang" class="px-8 py-4 bg-white text-gray-700 border-2 border-gray-200 rounded-xl font-semibold text-lg hover:border-purple-400 hover:shadow-lg transition">
                                    Pelajari Lebih Lanjut
                                </a>
                            </div>
                            <div class="flex items-center gap-8 pt-4">
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-purple-600">500+</div>
                                    <div class="text-gray-500 text-sm">Player</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-indigo-600">50+</div>
                                    <div class="text-gray-500 text-sm">Turnamen</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-3xl font-bold text-pink-600">20+</div>
                                    <div class="text-gray-500 text-sm">Tim</div>
                                </div>
                            </div>
                        </div>
                        <div class="relative">
                            <div class="absolute inset-0 bg-gradient-to-r from-purple-400 to-pink-400 rounded-3xl blur-3xl opacity-30"></div>
                            <div class="relative bg-white rounded-3xl shadow-2xl p-8 border border-gray-100">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="bg-gradient-to-br from-purple-500 to-indigo-500 rounded-2xl p-6 text-white">
                                        <div class="text-4xl mb-2">🎮</div>
                                        <div class="font-bold">Mobile Legends</div>
                                        <div class="text-sm opacity-80">12 Tournament</div>
                                    </div>
                                    <div class="bg-gradient-to-br from-pink-500 to-rose-500 rounded-2xl p-6 text-white">
                                        <div class="text-4xl mb-2">⚽</div>
                                        <div class="font-bold">PUBG Mobile</div>
                                        <div class="text-sm opacity-80">8 Tournament</div>
                                    </div>
                                    <div class="bg-gradient-to-br from-amber-500 to-orange-500 rounded-2xl p-6 text-white">
                                        <div class="text-4xl mb-2">🏀</div>
                                        <div class="font-bold">Free Fire</div>
                                        <div class="text-sm opacity-80">10 Tournament</div>
                                    </div>
                                    <div class="bg-gradient-to-br from-cyan-500 to-blue-500 rounded-2xl p-6 text-white">
                                        <div class="text-4xl mb-2">🎯</div>
                                        <div class="font-bold">Valorant</div>
                                        <div class="text-sm opacity-80">5 Tournament</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Tournament Section -->
            <section id="turnamen" class="py-20 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-4xl font-bold text-gray-900 mb-4">Turnamen <span class="bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">Aktif</span></h2>
                        <p class="text-xl text-gray-600 max-w-2xl mx-auto">Ikuti berbagai tournament menarik dengan hadiah menarik dan kompetisi yang seru</p>
                    </div>
                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <!-- Tournament Card 1 -->
                        <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 overflow-hidden">
                            <div class="bg-gradient-to-r from-purple-500 to-indigo-500 h-3"></div>
                            <div class="p-6">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="px-3 py-1 bg-green-100 text-green-700 text-sm font-medium rounded-full">Aktif</span>
                                    <span class="text-gray-500 text-sm">45 peserta</span>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-purple-600 transition">MLBB Championship</h3>
                                <p class="text-gray-600 mb-4">Turnamen Mobile Legends terbesar di Samarinda dengan hadiah puluhan juta rupiah.</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-gray-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span>15 Mei 2026</span>
                                    </div>
                                    <a href="#" class="text-purple-600 font-semibold hover:underline">Lihat Detail →</a>
                                </div>
                            </div>
                        </div>
                        <!-- Tournament Card 2 -->
                        <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 overflow-hidden">
                            <div class="bg-gradient-to-r from-pink-500 to-rose-500 h-3"></div>
                            <div class="p-6">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="px-3 py-1 bg-green-100 text-green-700 text-sm font-medium rounded-full">Aktif</span>
                                    <span class="text-gray-500 text-sm">32 peserta</span>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-pink-600 transition">PUBG Mobile Open</h3>
                                <p class="text-gray-600 mb-4">Kompetisi PUBG Mobile dengan format survival yang menegangkan.</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-gray-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span>20 Mei 2026</span>
                                    </div>
                                    <a href="#" class="text-pink-600 font-semibold hover:underline">Lihat Detail →</a>
                                </div>
                            </div>
                        </div>
                        <!-- Tournament Card 3 -->
                        <div class="group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 overflow-hidden">
                            <div class="bg-gradient-to-r from-amber-500 to-orange-500 h-3"></div>
                            <div class="p-6">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-sm font-medium rounded-full">Segera</span>
                                    <span class="text-gray-500 text-sm">- peserta</span>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-amber-600 transition">Free Fire League</h3>
                                <p class="text-gray-600 mb-4">Turnamen Free Fire terbaru dengan format tim 4 orang.</p>
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2 text-gray-500">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        <span>1 Juni 2026</span>
                                    </div>
                                    <a href="#" class="text-amber-600 font-semibold hover:underline">Lihat Detail →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-12">
                        <a href="{{ route('tournaments.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white rounded-xl font-semibold hover:shadow-lg transition">
                            Lihat Semua Turnamen
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </a>
                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section id="tentang" class="py-20 bg-gradient-to-br from-purple-50 to-indigo-50">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-4xl font-bold text-gray-900 mb-4">Mengapa <span class="bg-gradient-to-r from-purple-600 to-indigo-600 bg-clip-text text-transparent">FFBG?</span></h2>
                        <p class="text-xl text-gray-600 max-w-2xl mx-auto">Platform tournament e-sports terbaik di Samarinda</p>
                    </div>
                    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                        <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition text-center group">
                            <div class="w-16 h-16 bg-gradient-to-r from-purple-500 to-indigo-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Komunitas Aktif</h3>
                            <p class="text-gray-600">Ribuan player aktif dari berbagai game.</p>
                        </div>
                        <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition text-center group">
                            <div class="w-16 h-16 bg-gradient-to-r from-pink-500 to-rose-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Hadiah Menarik</h3>
                            <p class="text-gray-600">Pemenang mendapatkan hadiah menarik.</p>
                        </div>
                        <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition text-center group">
                            <div class="w-16 h-16 bg-gradient-to-r from-amber-500 to-orange-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Turnamen Terverifikasi</h3>
                            <p class="text-gray-600">Setiap tournament diverifikasi oleh admin.</p>
                        </div>
                        <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition text-center group">
                            <div class="w-16 h-16 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900 mb-2">Registrasi Mudah</h3>
                            <p class="text-gray-600">Daftar tim dengan cepat dan mudah.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Section -->
            <section class="py-20 bg-gradient-to-r from-purple-600 to-indigo-600">
                <div class="max-w-4xl mx-auto px-4 text-center">
                    <h2 class="text-4xl font-bold text-white mb-4">Siap Mengikuti Tournament?</h2>
                    <p class="text-xl text-white/90 mb-8">Daftar sekarang dan mulai kompetisi dengan player terbaik di Samarinda</p>
                    <div class="flex flex-wrap justify-center gap-4">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="px-8 py-4 bg-white text-purple-600 rounded-xl font-semibold text-lg hover:shadow-xl hover:scale-105 transition">
                                ke Dashboard
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="px-8 py-4 bg-white text-purple-600 rounded-xl font-semibold text-lg hover:shadow-xl hover:scale-105 transition">
                                Daftar Sekarang
                            </a>
                            <a href="{{ route('login') }}" class="px-8 py-4 bg-transparent border-2 border-white text-white rounded-xl font-semibold text-lg hover:bg-white/10 transition">
                                Login
                            </a>
                        @endauth
                    </div>
                </div>
            </section>

            <!-- Footer -->
            <footer class="bg-gray-900 text-white py-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="grid md:grid-cols-4 gap-8">
                        <div class="col-span-2">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-gradient-to-r from-purple-600 to-indigo-600 rounded-xl flex items-center justify-center">
                                    <span class="text-white font-bold text-lg">F</span>
                                </div>
                                <span class="text-2xl font-bold">FFBG Samarinda</span>
                            </div>
                            <p class="text-gray-400 max-w-md">Forum dan Komunitas E-Sports terbesar di Samarinda. Saling menghargai, bersaing secara fair, dan berkembang bersama.</p>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-4">Menu</h4>
                            <ul class="space-y-2 text-gray-400">
                                <li><a href="#beranda" class="hover:text-white transition">Beranda</a></li>
                                <li><a href="#turnamen" class="hover:text-white transition">Turnamen</a></li>
                                <li><a href="#tentang" class="hover:text-white transition">Tentang</a></li>
                            </ul>
                        </div>
                        <div>
                            <h4 class="font-bold text-lg mb-4">Kontak</h4>
                            <ul class="space-y-2 text-gray-400">
                                <li>Samarinda, Kalimantan Timur</li>
                                <li>info@ffbg-samarinda.com</li>
                            </ul>
                        </div>
                    </div>
                    <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-500">
                        © 2026 FFBG Samarinda. All rights reserved.
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>