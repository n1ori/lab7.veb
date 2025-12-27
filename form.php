<div class="form-container">
    <form action="index.php" method="POST">
        
        <div class="form-group" style="border: 1px solid var(--color-accent); padding: 25px; border-radius: 10px;">
            <label class="question-title">Контактні дані <span class="required-mark">*</span></label>
            <p>
                <label>Ваше ім'я:</label><br>
                <input type="text" name="name" required placeholder="Введіть ваше ім'я...">
            </p>
            <p>
                <label>Ваш Email:</label><br>
                <input type="email" name="email" required placeholder="email@example.com">
            </p>
        </div>

        <div class="form-group grid-layout">
            <div>
                <label class="question-title">1. Як би ви описали свій настрій сьогодні?</label>
                <label class="option-label"><input type="radio" name="q1" value="Радісний/енергійний"> 🌞 Радісний/енергійний</label>
                <label class="option-label"><input type="radio" name="q1" value="Спокійний/задоволений"> 😌 Спокійний/задоволений</label>
                <label class="option-label"><input type="radio" name="q1" value="Нейтральний"> 😐 Нейтральний</label>
                <label class="option-label"><input type="radio" name="q1" value="Трохи пригнічений"> 😔 Трохи пригнічений</label>
                <label class="option-label"><input type="radio" name="q1" value="Стресовий/занепокоєний"> 😫 Стресовий/занепокоєний</label>
            </div>
            <div class="image-frame">
                <img src="111.png" alt="Mood Illustration (Файл 111.png не знайдено)">
            </div>
        </div>

        <div class="form-group">
            <label class="question-title">2. Які емоції ви відчуваєте найчастіше? (Оберіть + шкала 1-5)</label>
            
            <?php 
            $emotions = ["Радість" => "😄", "Спокій" => "🧘", "Тривога" => "😰", "Роздратування" => "😠", "Натхнення" => "💡"];
            foreach ($emotions as $name => $emoji): 
                $safeName = str_replace([' ', '/', '(', ')'], '_', $name);
            ?>
                <div style="margin-bottom: 10px;">
                    <label class="option-label">
                        <input type="checkbox" name="q2[]" value="<?php echo $name; ?>" onchange="toggleScale('scale_<?php echo $safeName; ?>')"> 
                        <?php echo $emoji . " " . $name; ?>
                    </label>
                    <div id="scale_<?php echo $safeName; ?>" class="scale-container">
                        <label style="font-size: 0.9em; color: var(--color-secondary);">Інтенсивність (1-5): <span id="val_<?php echo $safeName; ?>" style="color: white;">3</span></label><br>
                        <input type="range" name="scale_<?php echo $safeName; ?>" min="1" max="5" value="3" oninput="document.getElementById('val_<?php echo $safeName; ?>').innerText = this.value" style="width: 100%; accent-color: var(--color-accent);">
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="form-group grid-layout">
            <div>
                <label class="question-title">3. Що для вас означає самореалізація?</label>
                <label class="option-label"><input type="radio" name="q3" value="Кар’єра/навчання"> 🎯 Кар’єра та навчання</label>
                <label class="option-label"><input type="radio" name="q3" value="Таланти та хобі"> 🎨 Таланти та хобі</label>
                <label class="option-label"><input type="radio" name="q3" value="Волонтерство"> 🤝 Допомога іншим</label>
                <label class="option-label"><input type="radio" name="q3" value="Щастя в житті"> 🏡 Щастя в побуті</label>
            </div>
            <div class="image-frame">
                <img src="samorealisation.jpg" alt="ФОТО НЕ ЗНАЙДЕНО: перевірте назву samorealisation.jpg">
            </div>
        </div>

        <div class="form-group">
            <label class="question-title">4. Що приносить вам задоволення?</label>
            <label class="option-label"><input type="radio" name="q4" value="Досягнення цілей"> 🏆 Досягнення цілей</label>
            <label class="option-label"><input type="radio" name="q4" value="Нові знайомства"> 🗣️ Нові знайомства</label>
            <label class="option-label"><input type="radio" name="q4" value="Творчість"> 🎭 Творчість</label>
            <label class="option-label"><input type="radio" name="q4" value="Спорт"> 🏃 Фізична активність</label>
            
            <div style="margin-top:20px; text-align:center;">
                <video autoplay loop muted playsinline style="width: 100%; border: 1px solid white; border-radius: 10px; max-width: 100%;">
                    <source src="animation_eva.mp4" type="video/mp4">
                    Ваш браузер не підтримує тег відео.
                </video>
            </div>
        </div>

        <div class="form-group">
            <label class="question-title">5. Що заважає реалізувати себе?</label>
            <label class="option-label"><input type="radio" name="q5" value="Брак часу"> ⏳ Брак часу</label>
            <label class="option-label"><input type="radio" name="q5" value="Невпевненість"> 😟 Невпевненість</label>
            <label class="option-label"><input type="radio" name="q5" value="Брак грошей"> 💸 Відсутність ресурсів</label>
        </div>

        <div class="form-group">
            <label class="question-title">6. Бажані зміни в наступному місяці?</label>
            <label class="option-label"><input type="radio" name="q6" value="Хобі" onclick="toggleOther(false)"> 🕰️ Час на хобі</label>
            <label class="option-label"><input type="radio" name="q6" value="Менше стресу" onclick="toggleOther(false)"> 🧘‍♂️ Менше стресу</label>
            <label class="option-label"><input type="radio" name="q6" value="Соціум" onclick="toggleOther(false)"> 🎉 Більше спілкування</label>
            <label class="option-label"><input type="radio" name="q6" value="other" onclick="toggleOther(true)"> ✏️ Власний варіант</label>
            <input type="text" name="q6_other" id="otherInput" placeholder="Напишіть тут..." style="display: none; margin-top: 15px;">
        </div>
        <div class="form-container">
    <form id="surveyForm" method="POST">
        <!-- Всі ваші поля тут -->
        
        <button type="submit">Надіслати відповідь</button>
    </form>
</div>