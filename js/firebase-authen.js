import { auth } from "./firebase-config.js";
import { saveUserData } from "./firebase-firestore.js";
import {
  createUserWithEmailAndPassword,
  signInWithEmailAndPassword,
} from "https://www.gstatic.com/firebasejs/12.4.0/firebase-auth.js";

document.addEventListener("DOMContentLoaded", () => {
  const registerForm = document.getElementById("registerForm");
  const loginForm = document.getElementById("loginForm");
  const message = document.getElementById("message");

  // === ĐĂNG KÝ ===
  if (registerForm) {
    registerForm.addEventListener("submit", async (e) => {
      e.preventDefault();

      const fullname = document.getElementById("fullname").value.trim();
      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value;

      try {
        const userCredential = await createUserWithEmailAndPassword(
          auth,
          email,
          password
        );
        const user = userCredential.user;

        await saveUserData(user.uid, {
          fullname,
          email,
          createdAt: new Date().toISOString(),
          role: "user",
        });

        message.textContent = "✅ Đăng ký thành công!";
        message.style.color = "green";

        setTimeout(() => {
          window.location.href = "DangNhap.php";
        }, 1500);
      } catch (error) {
        console.error(error);
        message.textContent = "❌ Tài khoản đã tồn tại hoặc không hợp lệ!";
        message.style.color = "red";
      }
    });
  }

  // === ĐĂNG NHẬP ===
  if (loginForm) {
    loginForm.addEventListener("submit", async (e) => {
      e.preventDefault();

      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value;

      try {
        const userCredential = await signInWithEmailAndPassword(
          auth,
          email,
          password
        );
        const user = userCredential.user;

        message.textContent = `✅ Đăng nhập thành công! Xin chào ${user.email}`;
        message.style.color = "green";

        // ✅ CHUYỂN ĐÚNG SANG TRANGCHU.PHP
        setTimeout(() => {
          window.location.href = "TrangChu.php";
        }, 1500);
      } catch (error) {
        console.error(error);
        // Kiểm tra loại lỗi
        if (error.code === 'auth/user-not-found') {
          message.textContent = "❌ Tài khoản này không tồn tại!";
        } else if (error.code === 'auth/wrong-password' || error.code === 'auth/invalid-credential') {
          message.textContent = "❌ Sai tên người dùng hoặc mật khẩu";
        } else {
          message.textContent = "❌ Sai tên người dùng hoặc mật khẩu";
        }
        message.style.color = "red";
		  
		// ✅ TỰ ĐỘNG XÓA MẬT KHẨU CŨ
      document.getElementById("password").value = "";
      }
    });
  }
});
