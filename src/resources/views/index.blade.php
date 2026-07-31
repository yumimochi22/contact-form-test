<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/index.css') }}" />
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
        <div class="contact-form__content">
            <div class="contact-form__heading">
                <h2>お問い合わせ</h2>
            </div>
            <form class="form" action="/contacts/confirm" method="post">
                @csrf
                <!--名前-->
                <div class="form__group">
                    <div class="form__group--title">
                        <span class="form__label--item">お名前</span>
                        <span class="form__label--required">必須</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--name">
                            <input type="text" name="first_name" placeholder="例 : 山田" value="{{ old('last_name') }}" />
                            <input type="text" name="last_name" placeholder="例 : 太郎" value="{{ old('first_name') }}" />
                        </div>
                        <div class="form__error">
                            @error('first_name')
                            {{ $message }}
                            @enderror
                            @error('last_name')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>
                <!--性別-->
                <div class="form__group">
                    <div class="form__group--title">
                        <span class="form__label--item">性別</span>
                        <span class="form__label--required">必須</span>
                    </div>
                    <div class="form__group-content">
                        <input type="radio" id="male" name="gender" value="male">
                        <label for="male">男性</label>
                        <input type="radio" id="female" name="gender" value="female">
                        <label for="female">女性</label>
                        <input type="radio" id="other" name="gender" value="other">
                        <label for="other">その他</label>
                        <div class="form__error">
                            @error('gender')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>
                <!--メールアドレス-->
                <div class="form__group">
                    <div class="form__group--title">
                        <span class="form__label--item">メールアドレス</span>
                        <span class="form__label--required">必須</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input-text">
                            <input type="email" name="email" placeholder="例 test@example.com" value="{{ old('email') }}"/>
                        </div>
                        <div class="form__error">
                            @error('email')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>
                <!--電話番号-->
                <div class="form__group">
                    <div class="form__group--title">
                        <span class="form__label--item">電話番号</span>
                        <span class="form__label--required">必須</span>
                    </div>
                    <div class="form__group-content">
                        <div class="tel-group">
                            <input class="tel-input" type="text" name="tel1" placeholder="080" maxlength="3" value="{{ old('tel1') }}" />
                            <input class="tel-input" type="text" name="tel2" placeholder="1234" maxlength="4" value="{{ old('tel2') }}" />
                            <input class="tel-input" type="text" name="tel3" placeholder="5678" maxlength="4" value="{{ old('tel3') }}" />
                        </div>
                        <div class="form__error">
                            @error('tel1')
                            {{ $message }}
                            @enderror
                            @error('tel2')
                            {{ $message }}
                            @enderror
                            @error('tel3')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>
                <!--住所-->
                <div class="form__group">
                    <div class="form__group--title">
                        <span class="form__label--item">住所</span>
                        <span class="form__label--required">必須</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--text">
                            <input type="text" name="address" placeholder="住所を入力してください" value="{{ old('address') }}"/>
                        </div>
                        <div class="form__error">
                            @error('address')
                            {{ $message }}
                            @enderror
                        </div>
                    </div>
                </div>
                <!--建物名-->
                <div class="form__group">
                    <div class="form__group--title">
                        <span class="form__label--item">建物名</span>
                    </div>
                    <div class="form__group-content">
                        <div class="form__input--text">
                            <input type="text" name="building" placeholder="建物名を入力してください" value="{{ old('building') }}" />
                        </div>
                    </div>
                </div>
                <!--お問い合わせ種類-->
                    <div class="form__group"> 
                        <div class="form__group--title">
                            <span class="form__label--item">お問い合わせの種類</span>
                            <span class="form__label--required">必須</span>
                        </div>
                        <div class="form__group-content">
                            <select id="category" class="form__input--select" name="category_id">
                                <option value="" selected disabled>選択してください</option>
                                <option value="1">商品のお届けについて</option>
                                <option value="2">商品の交換について</option>
                                <option value="3">商品トラブル</option>
                                <option value="4">ショップへのお問い合わせ</option>
                                <option value="5">その他</option>
                            </select>
                            <div class="form__error">
                                @error('category')
                                {{ $message }}
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form__group">
                        <div class="form__group--title">
                            <span class="form__label--item">お問い合わせ内容</span>
                            <span class="form__label--required">必須</span>
                        </div>
                        <div class="form__group-content">
                            <div class="form__input--textarea">
                                <textarea id="detail" name="detail" placeholder="お問い合わせ内容をご記入ください">{{ old('detail')}}</textarea>
                            </div>
                            <div class="form__error">
                                @error('detail')
                                {{ $message }}
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="form__button">
                        <button class="form__button-submit" type="submit">送信</button>
                    </div>
            </form>
        </div>
    </main>

</body>
</html>