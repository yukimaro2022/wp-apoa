<div class="p-form">
    <ul class="p-form__list">
        <li class="p-form__item">
            <div class="p-form__title">
                <label>お名前</label>
                <span>必須</span>
            </div>
            <div class="p-form__input p-formInput">[text* your-name placeholder "山田花子"]</div>
        </li>
        <li class="p-form__item">
            <div class="p-form__title p-form__title--type02">
                <label>フリガナ</label>
                <span>必須</span>
            </div>
            <div class="p-form__input p-formInput p-formInput--sm">[text* your-name-kana placeholder "ヤマダハナコ"]</div>
        </li>
        <li class="p-form__item">
            <div class="p-form__title">
                <label>住所1</label>
            </div>
            <div class="p-form__input p-formInput">[text your-address-1 placeholder "東京都千代田区丸の内1-1-1"]</div>
        </li>
        <li class="p-form__item">
            <div class="p-form__title">
                <label>住所2</label>
            </div>
            <div class="p-form__input p-formInput">
                <div class="p-formInput__post">〒[text your-postcode placeholder "100-0001"]</div>
                <div class="p-formInput__address">[text your-address-2 placeholder "東京都千代田区丸の内" ]</div>
                <div class="p-formInput__address">[text your-address-3 placeholder "1-1-1"]</div>
            </div>
        </li>
        <li class="p-form__item">
            <div class="p-form__title">
                <label>電話番号1</label>
            </div>
            <div class="p-form__input p-formInput">[tel your-tel-1 placeholder "090-0000-0000"]</div>
        </li>
        <li class="p-form__item">
            <div class="p-form__title">
                <label>電話番号2</label>
            </div>
            <div class="p-form__input p-formInput p-formInput--tel">
                [tel your-tel-2-1 placeholder "090"]-[tel your-tel-2-2 placeholder "0000"]-[tel your-tel-2-3 placeholder "0000"]
            </div>
        </li>
        <li class="p-form__item">
            <div class="p-form__title">
                <label>メールアドレス</label>
            </div>
            <div class="p-form__input p-formInput">
                [email your-email placeholder "abc@example.com" ]
            </div>
        </li>
        <li class="p-form__item">
            <div class="p-form__title">
                <label>セレクトボックス</label>
            </div>
            <div class="p-form__input p-formSelect">
                [select your-select first_as_label "選択してください" "選択肢1" "選択肢2" "選択肢3"]
            </div>
        </li>
        <li class="p-form__item p-form__item--alignStart">
            <div class="p-form__title p-form__title--aiStart">
                <label>トリッキーなレイアウト1</label>
            </div>
            <div class="p-form__input p-form__input--date p-formDate">
                <div class="p-formDate__flex">
                    <label class="p-formDate__label">第一希望</label>
                    <div class="p-form__dataBlock">
                        <div class="p-form__dataBlockFlex">
                            <label class="p-form__dataBlockLabel">日時</label>
                            <div class="p-form__dataBlockDate p-formCalendar">[date your-date-1]</div>
                        </div>
                        <div class="p-form__dataBlockFlex">
                            <label class="p-form__dataBlockLabel">時間</label>
                            <div class="p-form__dataBlockSelect p-formSelect">[select your-time-1 first_as_label "時間帯を選択" "8:00-9:00" "9:00-10:00" "10:00-11:00"]</div>
                        </div>
                    </div>
                </div>
                <div class="p-formDate__flex">
                    <label class="p-formDate__label">第二希望</label>
                    <div class="p-form__dataBlock">
                        <div class="p-form__dataBlockFlex">
                            <label class="p-form__dataBlockLabel">日時</label>
                            <div class="p-form__dataBlockDate p-formCalendar">[date your-date-2]</div>
                        </div>
                        <div class="p-form__dataBlockFlex">
                            <label class="p-form__dataBlockLabel">時間</label>
                            <div class="p-form__dataBlockSelect p-formSelect">[select your-time-2 first_as_label "時間帯を選択" "8:00-9:00" "9:00-10:00" "10:00-11:00"]</div>
                        </div>
                    </div>
                </div>
            </div>
        </li>
        <li class="p-form__item p-form__item--alignStart">
            <div class="p-form__title p-form__title--aiStart p-form__title--type03">
                <label>トリッキーなレイアウト2</label>
                <span>必須</span>
            </div>
            <div class="p-form__input p-form__input--number p-formNumber p-formValidation">
                <p class="p-formNumber__txt">テキストが入りますテキストが入ります</p>
                <div class="p-formNumber__flex">
                    <div class="p-formNumber__block">
                        <label class="p-formNumber__blockLabel01">大人</label>
                        <div class="p-formNumber__blockInput p-formInput">
                            [text* number-adult]
                        </div>
                        <label class="p-formNumber__blockLabel02">人</label>
                    </div>
                    <div class="p-formNumber__block">
                        <label class="p-formNumber__blockLabel01">子ども</label>
                        <div class="p-formNumber__blockInput p-formInput">
                            [text* number-child]
                        </div>
                        <label class="p-formNumber__blockLabel02">人</label>
                    </div>
                </div>
                <span class="p-formValidation__error">入力してください。</span>
            </div>
        </li>
        <li class="p-form__item ">
            <div class="p-form__title">
                <label>チェックボックス1</label>
            </div>
            <div class="p-form__input p-form__input--checkbox p-formCheckbox">
                [checkbox your-checkbox-1 use_label_element "チェックボックス01" "チェックボックス02" "チェックボックス03" "チェックボックス04" "チェックボックス05" "チェックボックス06" ]
            </div>
        </li>
        <li class="p-form__item ">
            <div class="p-form__title p-form__title--aiStart">
                <label>チェックボックス2</label>
            </div>
            <div class="p-form__input p-form__input--checkbox p-formCheckbox p-formCheckbox--vertical">
                [checkbox your-checkbox-2 use_label_element "チェックボックス01" "チェックボックス02" "チェックボックス03" "チェックボックス04" "チェックボックス05" "チェックボックス06"]
            </div>
        </li>
        <li class="p-form__item ">
            <div class="p-form__title">
                <label>ラジオボタン1</label>
            </div>
            <div class="p-form__input p-form__input--radio p-formRadio">
                [radio your-radio-1 use_label_element default:1 "ラジオボタン01" "ラジオボタン02" "ラジオボタン03" "ラジオボタン04" "ラジオボタン05"]
            </div>
        </li>
        <li class="p-form__item ">
            <div class="p-form__title p-form__title--aiStart">
                <label>ラジオボタン2</label>
            </div>
            <div class="p-form__input p-form__input--radio p-formRadio p-formRadio--vertical">
                [radio your-radio-2 use_label_element default:1 "ラジオボタン01" "ラジオボタン02" "ラジオボタン03" "ラジオボタン04" "ラジオボタン05" ]
            </div>
        </li>
        <li class="p-form__item">
            <div class="p-form__title p-form__title--aiStart">
                <label>ファイル添付</label>
            </div>
            <div class="p-form__input p-formFile">
                [file your-file-1 limit:3mb filetypes:jpg|png|pdf class:form__file]
                [file your-file-2 limit:3mb filetypes:jpg|png|pdf class:form__file]
                [file your-file-3 limit:3mb filetypes:jpg|png|pdf class:form__file]
            </div>
        </li>
        <li class="p-form__item ">
            <div class="p-form__title p-form__title--aiStart">
                <label>お問い合わせ内容</label>
            </div>
            <div class="p-form__input p-formTextarea">[textarea your-message]</div>
        </li>
    </ul>
    <p class="p-form__privacy">
        <a href="パスを入れる" target="_blank">プライバシーポリシー</a>をご一読のうえ、同意いただける場合は下記にチェックをして送信してください。
    </p>
    <div class="p-form__acceptance p-formCheckbox">
        [acceptance acceptance-1]プライバシーポリシーに同意します。[/acceptance]
    </div>
    <div class="p-form__submit p-formBtn">
        [submit "送信する"]
    </div>
</div>