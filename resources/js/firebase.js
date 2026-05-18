import './bootstrap';
import './firebase';

// Import the functions you need from the SDKs you need
import { initializeApp } from "firebase/app";
import { getAnalytics } from "firebase/analytics";
// TODO: Add SDKs for Firebase products that you want to use
// https://firebase.google.com/docs/web/setup#available-libraries

// Your web app's Firebase configuration
// For Firebase JS SDK v7.20.0 and later, measurementId is optional
const firebaseConfig = {
  apiKey: "AIzaSyDb59btBhcVOnLD501Yev-Q9xQuoPhrrh8",
  authDomain: "simantan-mobile.firebaseapp.com",
  projectId: "simantan-mobile",
  storageBucket: "simantan-mobile.firebasestorage.app",
  messagingSenderId: "475918627512",
  appId: "1:475918627512:web:003ff112addcae6889fa4d",
  measurementId: "G-KT48RN1PQJ"
};

// Initialize Firebase
const app = initializeApp(firebaseConfig);
const analytics = getAnalytics(app);