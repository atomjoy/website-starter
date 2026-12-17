@props(['url' => null])

@php
  $utmLink = '?utm_source=newsletter&utm_medium=email&utm_campaign=' . urlencode($newsletter->utm_campaign ?? 'button_link');
@endphp

<!DOCTYPE html>
<html lang="pl">

<head>
  <meta charset="UTF-8" />
  <title>{{ $newsletter->title }}</title>

  <style>
    #atomjoy-body {
      float: left;
      width: 100%;
      font-size: 16px;
      min-height: 100%;
      font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Open Sans', 'Google Sans', Roboto, Oxygen, Ubuntu, Cantarell, Poppins, Arial, Helvetica, 'Helvetica Neue', monospace, sans-serif;
      color: #333;
      background: #fafafa;
      /* background: url('https://raw.githubusercontent.com/atomjoy/signatures/refs/heads/main/img/bg5.png') center / cover no-repeat; */
      /* background-image: url('https://raw.githubusercontent.com/atomjoy/icons/refs/heads/main/laptop/mac3.webp');
      background-position: center;
      background-size: cover; */
    }

    table img {
      display: inline-block;
      max-width: 100%;
      border: 0px;
    }

    table a {
      font-size: 16px;
      color: #0066cc;
      text-decoration: none;
    }

    .atomjoy-mail-h1 {
      margin-top: 0px;
      font-size: 20px;
      font-weight: 700;
      color: #000;
    }

    .atomjoy-mail-bg {
      background: #fafafa;
    }

    .atomjoy-mail-button:hover {
      background: #7dd100 !important;
      transition: all .6s;
    }

    @media screen and (max-device-width:640px),
    screen and (max-width:640px) {
      .w100pc {
        width: 100% !important;
        min-width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
      }
    }
  </style>
</head>

<body style="margin:0px; padding:0; background-color: #ffffff">

  <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
         bgcolor="transparent" id="atomjoy-body">
    <tr>
      <td align="center">
        {{-- Header --}}
        <table width="90%" cellpadding="0" cellspacing="0" bgcolor="transparent"
               style="padding-bottom:10px;max-width:650px;margin-top:90px;">
          <tr>
            <td align="center">
              <img src="{{ url('default/logo.webp') }}"
                   alt="" height="90"
                   style="display:block;margin-bottom:20px;border-radius: 50%;">
            </td>
          </tr>
          <tr>
            <td align="right">
              <a href="{{ $newsletter->link_url . $utmLink }}" style="font-size:12px;color:#999;">Zobacz w przeglądarce</a>
            </td>
          </tr>
        </table>

        {{-- Content --}}
        <table role="presentation" width="90%" cellpadding="0" cellspacing="0"
               bgcolor="#ffffff"
               style="background: #fff;padding:25px;width:90%;max-width:650px;border-radius:6px;border-bottom:3px solid #000;">
          <tr>
            <td align="center">
              @if ($newsletter->image)
              <img src="{{ url('/image/' . $newsletter->image) ?: url('default/email/banner.webp') }}"
                alt="" width="100%"
                style="display:block;margin-bottom:20px;border-radius: 10px;">
              @endif
            </td>
          </tr>

          <tr>
            <td>
              <p class="atomjoy-mail-h1">{{ ucfirst($newsletter->title) ?? 'Najnowszy newsletter' }}!</p>
              <p>{{ $newsletter->content ?? "Porcja świeżych informacji tylko dla Ciebie." }}</p>
            </td>
          </tr>

          <tr>
            <td align="center" style="padding:20px;">
              <div style="margin: 30px 0px 30px 0px;">
                <a href="{{ $newsletter->link_url . $utmLink }}" class="atomjoy-mail-button" target="_blank"
                  style="background:#000;color:#fff;font-size:16px;font-weight:650;padding: 13px 35px;text-decoration:none;border-radius:6px;">
                   {{ $newsletter->link_text ?? 'Zobacz więcej' }}
                </a>
              </div>
            </td>
          </tr>

          @if ($newsletter->code)
          <tr>
            <td align="center" style="padding:20px;">
              <div style="font-size: 24px; font-weight: 900; text-transform: uppercase">Kod promocyjny</div>
              <div style="font-weight: 700; font-size: 26px;margin-top: 10px; padding: 20px 0px 20px 0px; border-radius: 5px; background: #ffcc00; color: #000000; border: 1px solid #000000">
                {{ $newsletter->code }}
              </div>
            </td>
          </tr>
          @endif

          <tr>
            <td>
              <hr style="border: 0; border-top: 1px solid #fafafa; margin: 20px 0;">
              <div style="margin: 0px 0px; font-weight: 700">
                {{ $newsletter->regards ?? 'Pozdrawiamy' }}
              </div>
              {{ ucfirst($user->name) ?? 'Kliencie' }}
              {{-- <p style="font-size: 12px; color: #a0aec0;">Ta wiadomość została wysłana automatycznie. Jeśli to nie Ty, możesz zignorować tego maila.</p> --}}
            </td>
          </tr>
        </table>

        {{-- Footer --}}
        <table width="90%" cellpadding="0" cellspacing="0" bgcolor="transparent"
               style="padding:25px;max-width:650px;margin-bottom:90px;color:#999;font-size:12px;">
          <tr>
            <td align="center" style="padding-top:20px;">
              @foreach (config('social.profiles', []) as $platform => $value)
                  @if ($value)
                      <a href="{{ config('app.url', '') . '/redirect/social/' . $platform }}?utm_source=newsletter&utm_medium=email&utm_campaign=footer_links" target="_blank">
                          <img src="https://raw.githubusercontent.com/atomjoy/blade-email-template/refs/heads/main/icons/{{$platform}}.png"
                              alt="" width="30px" style="border-radius: 50%;">
                      </a>
                  @endif
              @endforeach
            </td>
          </tr>

          <tr>
            <td align="center" style="padding-top:20px;">
              <p>
                Pozdrawiamy © {{ date('Y')}} {{ config('app.name', '') }}
              </p>

              <p>
                <a href="{{ url('unsubscribe') }}" target="_blank" style=" font-size: 12px; color: #999">Wypisz się</a>
              </p>

              <p>
                <x-newsletter.tracking-pixel :newsletter="$newsletter" :user="$user"/>
              </p>
            </td>
          </tr>
        </table>

      </td>
    </tr>
  </table>

</body>

</html>