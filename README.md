# ChatPro Backend API Documentation

هذا الملف يحتوي على توثيق لكيفية إعداد المشروع من الصفر لتشغيله على جهازك المحلي، بالإضافة إلى جميع مسارات (Endpoints) الواجهة الخلفية وكيفية استخدامها، وشرح لكيفية الاتصال بخدمة WebSocket في واجهة React (Frontend) لاستقبال الرسائل في الوقت الفعلي.

---

## 🚀 إعداد وتثبيت المشروع (Installation & Setup)

لإعداد المشروع وتشغيله على جهازك بعد تحميله من GitHub، اتبع الخطوات التالية:

### 1. تثبيت الحزم والمتطلبات
تأكد من وجود PHP و Composer مثبتين لديك، ثم قم بتشغيل الأمر التالي في مجلد `chatpro_backend`:
```bash
composer install
```

### 2. إعداد ملف البيئة (.env)
قم بنسخ ملف `.env.example` إلى ملف جديد باسم `.env`:
```bash
cp .env.example .env
```
افتح ملف `.env` وقم بتعديل بيانات قاعدة البيانات لتناسب إعداداتك:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=
```

### 3. توليد مفتاح التطبيق
```bash
php artisan key:generate
```

### 4. إنشاء الجداول وإضافة البيانات الأساسية (Migrations & Seeders)
بعد إنشاء قاعدة البيانات، قم بتشغيل الأمر التالي لإنشاء الجداول وإضافة المحادثات الافتراضية:
```bash
php artisan migrate --seed
```

### 5. تشغيل السيرفرات المطلوبة
لتعمل المنصة بجميع ميزاتها (بما فيها الرسائل اللحظية عبر WebSockets)، ستحتاج إلى فتح **3 نوافذ Terminal (موجهات أوامر)** في نفس المجلد وتشغيل الأوامر التالية، كل أمر في نافذة منفصلة:

- **النافذة الأولى:** لتشغيل سيرفر الـ API الأساسي
  ```bash
  php artisan serve
  ```

- **النافذة الثانية:** لتشغيل سيرفر WebSockets (Reverb) الخاص بالرسائل اللحظية
  ```bash
  php artisan reverb:start
  ```

- **النافذة الثالثة:** لتشغيل طابور المهام (الضروري لبث الرسائل وإرسال الإيميلات)
  ```bash
  php artisan queue:work
  ```

الآن أصبح المشروع جاهزاً لاستقبال الطلبات على الرابط `http://localhost:8000`.

---

## 1. المصادقة والمستخدمين (Authentication)

### تسجيل حساب جديد
- **المسار:** `POST /api/register`
- **البيانات المطلوبة (Body - JSON):**
  - `fullname`: الاسم الكامل
  - `email`: البريد الإلكتروني
  - `password`: كلمة المرور
  - `password_confirmation`: تأكيد كلمة المرور

### تسجيل الدخول
- **المسار:** `POST /api/login`
- **البيانات المطلوبة (Body - JSON):**
  - `email`: البريد الإلكتروني
  - `password`: كلمة المرور
- **الاستجابة:** تُرجع بيانات المستخدم مع رمز الدخول (Token). يجب إرفاق هذا الـ Token في جميع الطلبات القادمة في الـ Headers:
  `Authorization: Bearer YOUR_TOKEN_HERE`

### جلب بيانات المستخدم الحالي
- **المسار:** `GET /api/me`
- **الوصف:** يُرجع تفاصيل المستخدم المسجل دخوله حالياً. (يتطلب Token).

### تسجيل الخروج
- **المسار:** `POST /api/logout`
- **الوصف:** يقوم بحذف الـ Token الحالي وإنهاء الجلسة. (يتطلب Token).

### تأكيد البريد الإلكتروني
- **المسار:** `POST /api/verifyEmail`
- **البيانات المطلوبة:** `code` (الكود الذي تم إرساله للإيميل).

### تأكيد الهوية (رفع البطاقة)
- **المسار:** `POST /api/verifyId`
- **البيانات المطلوبة:** `file` (ملف صورة/بطاقة الطالب - FormData).

---

## 2. المحادثات الجماعية والرسائل (Group Chats)

### جلب كل المحادثات التي ينتمي إليها المستخدم
- **المسار:** `GET /api/conversations`

### الدخول لمحادثة وجلب رسائلها
- **المسار:** `GET /api/chat/{id}`
- **الوصف:** `{id}` هو رقم المحادثة.

### إرسال رسالة في محادثة جماعية
- **المسار:** `POST /api/sendMessage`
- **البيانات المطلوبة:**
  - `conversation_id`: رقم المحادثة.
  - `text`: نص الرسالة.
  - `type`: نوع الرسالة (اختياري، القيم المسموحة: `message`, `question`, `answer`, `news`).

---

## 3. المحادثات الخاصة (Private Chats)

### جلب قائمة المحادثات الخاصة للمستخدم
- **المسار:** `GET /api/privateConversations`

### جلب رسائل محادثة خاصة معينة
- **المسار:** `GET /api/privateChat/{id}`
- **الوصف:** `{id}` هو رقم المحادثة الخاصة في جدول `conversation_privates`.

### إرسال رسالة خاصة
- **المسار:** `POST /api/messagePrivateSend`
- **البيانات المطلوبة:**
  - `receiver_id`: رقم (ID) المستخدم الذي تريد الإرسال إليه.
  - `text`: نص الرسالة (اختياري إذا كان هناك ملف).
  - `file`: ملف مرفق (اختياري - FormData).
- **ملاحظة:** إذا لم تكن هناك محادثة سابقة بين المستخدمين، سيتم إنشاء واحدة تلقائياً.

---

## 4. المساحات (Spaces)

### جلب جميع المساحات داخل محادثة
- **المسار:** `GET /api/{id}/spaces`
- **الوصف:** `{id}` هو رقم المحادثة.

### جلب بيانات مساحة محددة
- **المسار:** `GET /api/{conversation_id}/space/{id}`

### إنشاء مساحة مباشرة (للمشرفين فقط)
- **المسار:** `POST /api/createSpace`
- **البيانات المطلوبة:**
  - `conversation_id`: رقم المحادثة.
  - `name`: اسم المساحة.

### طلب إنشاء مساحة (للطلاب)
- **المسار:** `POST /api/demandSpace`
- **البيانات المطلوبة:**
  - `conversation_id`: رقم المحادثة.
  - `name`: اسم المساحة المطلوبة.
  - `description`: وصف أو سبب إنشاء المساحة.

---
---

## 💻 كيفية الاتصال بـ WebSockets (Laravel Reverb) في React

لكي تستقبل الرسائل بشكل فوري عند إرسالها دون الحاجة لتحديث الصفحة، يجب استخدام `Laravel Echo` مع `Pusher`. في الواجهة الأمامية (`chatpro_front`) لديك ملف `src/Echo.jsx`.

### 1. إعداد الـ Token بشكل ديناميكي
في ملف `Echo.jsx` الحالي، التوكن مكتوب بشكل ثابت. يجب تعديله ليأخذ الـ Token الخاص بالمستخدم الذي قام بتسجيل الدخول (مثلاً من الـ LocalStorage):

```javascript
import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

const token = localStorage.getItem('token'); // اجلب التوكن من مكان حفظه

const echo = new Echo({
    broadcaster: "reverb",
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: import.meta.env.VITE_REVERB_PORT ?? 8080,
    wssPort: import.meta.env.VITE_REVERB_PORT ?? 443,
    forceTLS: false,
    enabledTransports: ["ws"],
    auth: {
        headers: {
            Authorization: token ? `Bearer ${token}` : '',
        },
    },
});

export default echo;
```

### 2. الاستماع للرسائل في مكون React (Component)

عندما يدخل المستخدم إلى صفحة محادثة (مثلاً المحادثة رقم `1`)، في المكون الخاص بالدردشة (مثلاً `ChatPage.jsx`)، قم بالاستماع إلى القناة هكذا:

```javascript
import { useEffect, useState } from "react";
import echo from "../Echo"; // استيراد إعدادات Echo

const ChatPage = ({ conversationId }) => {
    const [messages, setMessages] = useState([]);

    useEffect(() => {
        // 1. عند الدخول، جلب الرسائل القديمة باستخدام API
        // fetch(`/api/chat/${conversationId}`, ...)
        // .then(data => setMessages(data.messages))

        // 2. الاستماع للرسائل الجديدة في الوقت الفعلي
        const channelName = `chat.${conversationId}`; // اسم القناة كما هو معرف في Backend
        const channel = echo.channel(channelName);
        
        const messageHandler = (e) => {
            console.log("رسالة جديدة وصلت:", e.message);
            // إضافة الرسالة الجديدة للقائمة
            setMessages((prevMessages) => [...prevMessages, e.message]);
        };

        // الاستماع للحدث ".messageSent" (يجب أن يبدأ بنقطة إذا كان لم يتم تحديد Namespace في Laravel)
        channel.listen('.messageSent', messageHandler);

        // 3. التنظيف عند الخروج من المحادثة
        return () => {
            channel.stopListening('.messageSent', messageHandler);
            echo.leaveChannel(channelName);
        };
    }, [conversationId]);

    return (
        <div>
            {messages.map(msg => (
                <div key={msg.id}>{msg.text}</div>
            ))}
        </div>
    );
};

export default ChatPage;
```

### ملاحظة هامة حول البث:
حاليًا، الواجهة الخلفية تقوم ببث (Broadcast) الحدث `messageSent` **فقط للرسائل الجماعية** (في `MessageController`). إذا كنت ترغب مستقبلاً بتفعيل البث للرسائل الخاصة، يجب عليك استدعاء الحدث `broadcast(new messageSent(...))` أو إنشاء حدث جديد داخل دالة `store` في `MessagePrivateController` وبثّه على قناة خاصة بالمحادثة الثنائية.
