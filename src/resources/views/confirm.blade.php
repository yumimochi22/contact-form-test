<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" contact="IE=edge" />
    <meta name="viewport" contact="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/confirm.css') }}" />
    <title>Contact Form</title>
</head>
<body>
    <header class="header">
        <div class="header__inner">
            <a class="header__logo" href="/">
                CONTACT
            </a>
        </div>
    </header>

    <main>
        <div class="confirm__content">
            <div class="confirm__heading">
                <h2>お問い合わせ内容確認</h2>
            </div>
            <form class="form" action="/contacts" method="post">
                @csrf
                <div class="confirm-table">
                    <table class="confirm-table__inner">
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">お名前</th>
                            <td class="confirm-table__text">
                                {{ $contact['first_name'] ?? '' }} {{ $contact['last_name'] ?? '' }} 
                                <input type="hidden" name="first_name" value="{{ $contact['first_name'] ?? '' }}" />
                                <input type="hidden" name="last_name" value="{{ $contact['last_name'] ?? '' }}" />
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">性別</th>
                            <td class="confirm-table__text">
                                @if(($contact['gender'] ?? '') == 'male')
                                    男性
                                @elseif(($contact['gender'] ?? '') == 'female')
                                    女性
                                @else
                                    その他
                                @endif
                                <input type="hidden" name="gender" value="{{ $contact['gender'] ?? '' }}" />
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">メールアドレス</th>
                            <td class="confirm-table__text">
                                {{ $contact['email'] ?? '' }}
                                <input type="email" name="email" value="{{ $contact['email'] ?? '' }}" readonly />
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">電話番号</th>
                            <td class="confirm-table__text">
                                {{ $contact['tel1'] ?? '' }} {{ $contact['tel2'] ?? '' }} {{ $contact['tel3'] ?? '' }}
                                <input type="hidden" name="tel1" value="{{ $contact['tel1'] ?? '' }}" />
                                <input type="hidden" name="tel2" value="{{ $contact['tel2'] ?? '' }}" />
                                <input type="hidden" name="tel3" value="{{ $contact['tel3'] ?? '' }}" />
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">住所</th>
                            <td class="confirm-table__text">
                                {{ $contact['address'] ?? '' }}
                                <input type="text" name="address" value="{{ $contact['address'] ?? '' }}" readonly />
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">建物名</th>
                            <td class="confirm-table__text">
                                {{ $contact['building'] ?? '' }}
                                <input type="text" name="building_name" value="{{ $contact['building'] ?? '' }}" readonly />
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">お問い合わせの種類</th>
                            <td class="confirm-table__text">
                                @switch($contact['category_id'])
                                    @case(1)
                                        商品のお届けについて
                                    @break
                                    @case(2)
                                        商品の交換について
                                    @break
                                    @case(3)
                                        商品トラブル
                                    @break
                                    @case(4)
                                        ショップへのお問い合わせ
                                        @break
                                    @case(5)
                                        その他
                                    @break
                                    @endswitch
                                <input type="hidden" name="category_id" value="{{ $contact['category_id'] ?? '' }}" />
                            </td>
                        </tr>
                        <tr class="confirm-table__row">
                            <th class="confirm-table__header">お問い合わせ内容</th>
                            <td class="confirm-table__text">
                                {{ $contact['detail'] ?? '' }}
                                <input type="text" name="detail" value="{{ $contact['detail'] ?? '' }}" readonly />
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="form__button">
                    <button class="form__button-submit" type="submit">送信</button>
                </div>
            </form>
        </div>
    </main>

</body>
</html>