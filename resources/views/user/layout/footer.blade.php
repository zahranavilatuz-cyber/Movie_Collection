<footer style="background:#183D6B; color:white; margin-top:60px;">
    <div style="max-width:1200px; margin:0 auto; padding:40px 20px;">

        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:30px;">

            {{-- Brand --}}
            <div>
                <h2 style="font-size:22px; font-weight:800; margin-bottom:10px;">
                    MyCinéMate
                </h2>
                <p style="color:#dbeafe; font-size:14px; line-height:1.6;">
                    Platform koleksi film & drama Asia.<br>
                    Temukan film favoritmu berdasarkan genre dan negara.
                </p>
            </div>

            {{-- Navigation --}}
            <div>
                <h3 style="font-size:16px; font-weight:700; margin-bottom:12px;">
                    Navigation
                </h3>
                <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:8px;">
                    <li>
                        <a href="{{ route('user.home') }}" style="color:#dbeafe; text-decoration:none;">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.genre.index') }}" style="color:#dbeafe; text-decoration:none;">
                            Genre
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('public.country.index') }}" style="color:#dbeafe; text-decoration:none;">
                            Country
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Info --}}
            <div>
                <h3 style="font-size:16px; font-weight:700; margin-bottom:12px;">
                    Information
                </h3>
                <p style="color:#dbeafe; font-size:14px; line-height:1.6;">
                    Dibuat untuk keperluan pembelajaran dan koleksi film pribadi.
                </p>
            </div>

        </div>

        {{-- Divider --}}
        <div style="border-top:1px solid rgba(255,255,255,0.2); margin:30px 0;"></div>

        {{-- Bottom --}}
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <div style="font-size:13px; color:#dbeafe;">
                © {{ date('Y') }} MyCinéMate. All rights reserved.
            </div>

            <div style="font-size:13px; color:#dbeafe;">
                Made with ❤️ using Laravel
            </div>
        </div>

    </div>
</footer>
