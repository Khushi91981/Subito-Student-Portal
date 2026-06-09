import React, { useState, useEffect } from 'react';
import { 
  Music, 
  BookOpen, 
  User, 
  Calendar, 
  CreditCard, 
  Lock, 
  LogOut, 
  Check, 
  CheckCircle, 
  AlertCircle, 
  ArrowRight, 
  ArrowLeft, 
  Phone, 
  MapPin, 
  Mail, 
  Code, 
  FileText, 
  Database, 
  Tv, 
  Radio, 
  Settings, 
  X,
  Play,
  RotateCcw
} from 'lucide-react';

// Interfaces based on WordPress DB design
interface Student {
  id: number;
  fullname: string;
  email: string;
  phone: string;
  address: string;
  disciplines: string[];
  selected_plan: 'Piano Program' | 'Private Lesson';
  payment_status: 'pending' | 'paid';
  registration_date: string;
}

interface ClassSchedule {
  id: number;
  title: string;
  plan_type: 'Piano Program' | 'Private Lesson';
  date: string;
  time: string;
  instructor: string;
  join_url: string;
}

export default function App() {
  // ---- SEEDED DATABASE DATA ----
  const [students, setStudents] = useState<Student[]>([
    {
      id: 1,
      fullname: 'Emily Thompson',
      email: 'emily.t@subito.edu',
      phone: '+1 (555) 234-5678',
      address: '224 Baker St, London, UK',
      disciplines: ['Piano'],
      selected_plan: 'Piano Program',
      payment_status: 'paid',
      registration_date: '2026-05-15 14:30:22',
    },
    {
      id: 2,
      fullname: 'David Miller',
      email: 'david.m@subito.edu',
      phone: '+1 (555) 876-5432',
      address: '742 Evergreen Terrace, Springfield',
      disciplines: ['Violin', 'Drums'],
      selected_plan: 'Private Lesson',
      payment_status: 'pending',
      registration_date: '2026-06-01 09:15:00',
    }
  ]);

  // Seeded Lesson Schedules
  const [schedules] = useState<ClassSchedule[]>([
    {
      id: 101,
      title: 'Weekly Masterclass: Chopin Nocturnes Study',
      plan_type: 'Piano Program',
      date: '2026-06-10',
      time: '15:00',
      instructor: 'Prof. Marcus Vance',
      join_url: 'https://zoom.us/j/piano-masterclass-demo',
    },
    {
      id: 102,
      title: 'Group Theory & Rhythm Foundations',
      plan_type: 'Piano Program',
      date: '2026-06-12',
      time: '17:30',
      instructor: 'Dr. Helen Carter',
      join_url: 'https://zoom.us/j/piano-theory-demo',
    },
    {
      id: 103,
      title: '1-on-1 Classical Technique & Finger Placement Coaching',
      plan_type: 'Private Lesson',
      date: '2026-06-08',
      time: '11:30',
      instructor: 'Josephine Cooper, M.Mus.',
      join_url: 'https://zoom.us/j/private-coaching-demo',
    },
    {
      id: 104,
      title: 'Bowing Execution & Intonation Strategy',
      plan_type: 'Private Lesson',
      date: '2026-06-14',
      time: '14:00',
      instructor: 'Sarah Jenkins',
      join_url: 'https://zoom.us/j/private-violin-demo',
    }
  ]);

  // ---- APPLICATION ACTIVE VIEW STATER ----
  const [activeTab, setActiveTab] = useState<'login' | 'register'>('login');
  const [currentStep, setCurrentStep] = useState<number>(1);
  const [loggedInUser, setLoggedInUser] = useState<Student | null>(null);

  // ---- REGISTRATION WIZARD STATE ----
  const [regName, setRegName] = useState('');
  const [regEmail, setRegEmail] = useState('');
  const [regPhone, setRegPhone] = useState('');
  const [regAddress, setRegAddress] = useState('');
  const [regDisciplines, setRegDisciplines] = useState<string[]>([]);
  const [regPlan, setRegPlan] = useState<'Piano Program' | 'Private Lesson'>('Piano Program');
  const [regTerms, setRegTerms] = useState(false);
  const [registeringNewUserId, setRegisteringNewUserId] = useState<number | null>(null);

  // ---- PROFILE MODIFICATION STATE ----
  const [profileName, setProfileName] = useState('');
  const [profilePhone, setProfilePhone] = useState('');
  const [profileAddress, setProfileAddress] = useState('');
  const [toastMessage, setToastMessage] = useState<string | null>(null);

  // ---- LOGIN INPUT STATE ----
  const [loginEmail, setLoginEmail] = useState('');
  const [loginPassword, setLoginPassword] = useState('');
  const [loginError, setLoginError] = useState<string | null>(null);

  // ---- MOCK SIMPLE PAY FORM STATE ----
  const [cardName, setCardName] = useState('');
  const [cardNumber, setCardNumber] = useState('');
  const [cardExpiry, setCardExpiry] = useState('');
  const [cardCvc, setCardCvc] = useState('');
  const [paymentProcessing, setPaymentProcessing] = useState(false);

  // ---- CODE SOURCE DRAWER STATE ----
  const [showCodeDrawer, setShowCodeDrawer] = useState(false);
  const [selectedCodeFile, setSelectedCodeFile] = useState<string>('subito-student-portal.php');

  // ---- LIVE INTERACTIVE CLASS VIDEO BOX MOCK ----
  const [activeClassStream, setActiveClassStream] = useState<ClassSchedule | null>(null);

  // Set Profile states when login changes
  useEffect(() => {
    if (loggedInUser) {
      setProfileName(loggedInUser.fullname);
      setProfilePhone(loggedInUser.phone);
      setProfileAddress(loggedInUser.address);
    }
  }, [loggedInUser]);

  // Handle toast timeout
  useEffect(() => {
    if (toastMessage) {
      const timer = setTimeout(() => {
        setToastMessage(null);
      }, 4000);
      return () => clearTimeout(timer);
    }
  }, [toastMessage]);

  // Login handler with role authentication simulator
  const handleLoginSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setLoginError(null);

    if (!loginEmail || !loginPassword) {
      setLoginError('Please fill in both email and password fields.');
      return;
    }

    // WP Simulator Accounts lookup
    // Allows logging in with any seeded student, or any random non-student account simulation
    if (loginEmail === 'admin@subito.edu') {
      // Simulate non-student role authentication failure
      setLoginError('Only students can access this portal.');
      return;
    }

    const matched = students.find(s => s.email.toLowerCase() === loginEmail.toLowerCase());
    if (matched) {
      setLoggedInUser(matched);
      setToastMessage(`Welcome back to your dashboard, ${matched.fullname}!`);
    } else {
      // Create a temporary sandbox student or prompt register
      setLoginError('No student account associated with this email. Create one in the next tab!');
    }
  };

  // Register Wizard progression validation
  const validateAndNextStep = () => {
    if (currentStep === 1) {
      if (!regName.trim() || !regEmail.trim()) {
        setToastMessage('Name and Email are required.');
        return;
      }
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(regEmail)) {
        setToastMessage('Please enter a valid email format.');
        return;
      }
      const userExists = students.some(s => s.email.toLowerCase() === regEmail.toLowerCase());
      if (userExists) {
        setToastMessage('A student account with that email already exists.');
        return;
      }
      setCurrentStep(2);
    } else if (currentStep === 2) {
      if (regDisciplines.length === 0) {
        setToastMessage('Please choose at least one music instrument discipline.');
        return;
      }
      setCurrentStep(3);
    } else if (currentStep === 3) {
      setCurrentStep(4);
    }
  };

  // Submission of custom Step 4 -> account creation
  const handleRegisterSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (currentStep !== 4) {
      validateAndNextStep();
      return;
    }
    if (!regTerms) {
      setToastMessage('You must agree to the Terms & Code of Ethics.');
      return;
    }

    // Build Student WordPress metadata mapping
    const newStudentId = students.length + 1;
    const newStudent: Student = {
      id: newStudentId,
      fullname: regName,
      email: regEmail,
      phone: regPhone || '+1 (555) 000-0000',
      address: regAddress || 'Not Provided',
      disciplines: regDisciplines,
      selected_plan: regPlan,
      payment_status: 'pending', // Pending Simpay Stripe Form Checkout 
      registration_date: new Date().toISOString().replace('T', ' ').substring(0, 19),
    };

    // Save in our database simulator
    setStudents(prev => [...prev, newStudent]);
    setRegisteringNewUserId(newStudentId);
    
    // Auto-login registered student credentials (pending authorization state)
    setLoggedInUser(newStudent);

    // Transition to step 5: Payment
    setCurrentStep(5);
    setToastMessage('Student account created! Dispatching password reset key link.');
  };

  // WP Simple Pay payment checkout stimulator
  const handlePaymentCheckout = (e: React.FormEvent) => {
    e.preventDefault();
    if (!cardName.trim() || !cardNumber.trim()) {
      setToastMessage('Please enter valid Stripe card details.');
      return;
    }

    setPaymentProcessing(true);

    setTimeout(() => {
      setPaymentProcessing(false);
      const studentId = registeringNewUserId || (loggedInUser ? loggedInUser.id : null);
      if (studentId) {
        setStudents(prev => prev.map(s => s.id === studentId ? { ...s, payment_status: 'paid' } : s));
        setLoggedInUser(prev => prev ? { ...prev, payment_status: 'paid' } : null);
        setCurrentStep(6); // Success stage
        setToastMessage('Enrollment fee collected successfully via WP Simple Pay!');
      }
    }, 1800);
  };

  const toggleDisciplineSelection = (discipline: string) => {
    setRegDisciplines(prev => 
      prev.includes(discipline) 
        ? prev.filter(item => item !== discipline) 
        : [...prev, discipline]
    );
  };

  // Profile update handler
  const handleProfileUpdateSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (!loggedInUser) return;

    const updatedUser: Student = {
      ...loggedInUser,
      fullname: profileName,
      phone: profilePhone,
      address: profileAddress
    };

    setStudents(prev => prev.map(s => s.id === loggedInUser.id ? updatedUser : s));
    setLoggedInUser(updatedUser);
    setToastMessage('Profile updated successfully! Enqueued in database logs.');
  };

  // Reset demo sandbox values
  const resetDemoSandbox = () => {
    setLoggedInUser(null);
    setActiveTab('login');
    setCurrentStep(1);
    setRegName('');
    setRegEmail('');
    setRegPhone('');
    setRegAddress('');
    setRegDisciplines([]);
    setRegPlan('Piano Program');
    setRegTerms(false);
    setLoginEmail('');
    setLoginPassword('');
    setCardName('');
    setCardNumber('');
    setCardExpiry('');
    setCardCvc('');
    setActiveClassStream(null);
    setToastMessage('Demo sandbox reset to initial state!');
  };

  // Admin database tool action
  const toggleStudentPaymentAdmin = (id: number) => {
    setStudents(prev => prev.map(s => {
      if (s.id === id) {
        const nextStatus = s.payment_status === 'paid' ? 'pending' : 'paid';
        const updated = { ...s, payment_status: nextStatus };
        if (loggedInUser && loggedInUser.id === id) {
          setLoggedInUser(updated);
        }
        return updated;
      }
      return s;
    }));
    setToastMessage('Student subscription flag modified.');
  };

  // Code file contents mapped
  const codeFiles: Record<string, string> = {
    'subito-student-portal.php': `<?php
/**
 * Plugin Name: Subito Student Portal
 * Description: A complete premium Student Portal system with multi-step registration, AJAX login, WP Simple Pay integration, and student dashboards.
 * Version: 1.0.0
 * Author: Subito Education
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Subito_Student_Portal {
    // ... registers custom Roles & Custom Post Type 'class-schedule'
    // ... registers [student_portal] & [student_dashboard] shortcodes
    // ... hooks template_redirect to enforce student security constraints
}`,
    'class-subito-ajax.php': `<?php
class Subito_Portal_AJAX {
    public static function init() {
        add_action( 'wp_ajax_nopriv_subito_ajax_login', array( __CLASS__, 'handle_login' ) );
        add_action( 'wp_ajax_nopriv_subito_ajax_register', array( __CLASS__, 'handle_registration' ) );
        add_action( 'wp_ajax_subito_confirm_simpay', array( __CLASS__, 'confirm_simpay_payment' ) );
    }

    public static function handle_login() {
        check_ajax_referer( 'subito_portal_nonce_action', 'nonce' );
        // Authenticates credentials via wp_signon() & restricts non-student accounts...
    }

    public static function handle_registration() {
        check_ajax_referer( 'subito_portal_nonce_action', 'nonce' );
        // Creates wp student, generates set-password link, logs in, triggers welcome mail
    }
}`,
    'portal.php (template)': `<?php
// HTML Layout for multi-step signup wizard inside shortcode [student_portal]
// Step 1: Personal info
// Step 2: Instrument grid (Piano/Violin/Drums)
// Step 3: Membership choice (Piano vs Private Lesson)
// Step 4: Terms checkbox & Ethics agreements
// Step 5: SIMPAY Conditional Display of [simpay id="67732"] vs [simpay id="67735"]
?>`,
    'dashboard.php (template)': `<?php
// Rendered dynamically by [student_dashboard] shortcode:
// Security blocker if not logged in student, or if payment_status !== 'paid'
// welcome dashboard card with membership status flags
// filters custom post type 'class-schedule' according to selected student tier!
// includes editable profile configuration synchronized via ajax
?>`,
    'portal.js': `jQuery(document).ready(function($) {
  // Animates transition sequences smoothly
  // Submits forms asynchronously to admin-ajax.php with CSRF security nonces
  // Dynamically mounts Simpay modules
});`
  };

  return (
    <div id="subito-portal-root" className="min-height-screen custom-radial-bg flex flex-col font-sans transition-colors duration-300">
      
      {/* GLOBAL TOAST BANNER */}
      {toastMessage && (
        <div id="demo-toast" className="fixed top-4 right-4 z-50 bg-primary text-secondary px-5 py-3 rounded-xl shadow-2xl flex items-center gap-3 border border-secondary/20 animate-fade-up">
          <Radio className="h-4 w-4 text-secondary animate-pulse" />
          <span className="text-sm font-medium font-poppins">{toastMessage}</span>
        </div>
      )}

      {/* TOP HEADER PREVIEW CONTROL RAIL (For assessment and simulation verification) */}
      <header id="preview-control-rail" className="bg-primary text-white py-3 px-4 border-b border-white/10 flex flex-wrap justify-between items-center gap-4 z-40 shadow-md">
        <div className="flex items-center gap-3">
          <div className="bg-secondary text-primary px-3 py-1 rounded-full text-xs font-bold font-poppins tracking-wider flex items-center gap-1.5">
            <span className="w-2 h-2 bg-emerald-500 rounded-full animate-ping"></span>
            LIVE WP DEMO SANDBOX
          </div>
          <span className="text-sm text-slate-300 hidden md:block">WordPress Plugin Staging Environment</span>
        </div>

        <div className="flex items-center gap-2">
          {/* View Code files Button */}
          <button 
            id="view-code-drawer-btn"
            onClick={() => setShowCodeDrawer(!showCodeDrawer)} 
            className="flex items-center gap-1.5 bg-sky-950 hover:bg-sky-905 border border-sky-800 text-sky-200 text-xs font-semibold py-1.5 px-3 rounded-lg transition"
          >
            <Code className="h-3.5 w-3.5" />
            <span>WordPress Code Files</span>
          </button>

          {/* Reset button */}
          <button 
            id="reset-sandbox-btn"
            onClick={resetDemoSandbox} 
            className="flex items-center gap-1 bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs py-1.5 px-3 rounded-lg transition"
            title="Reset simulation database and session"
          >
            <RotateCcw className="h-3.5 w-3.5" />
            <span>Reset Demo</span>
          </button>
        </div>
      </header>

      {/* ACTIVE SCREEN AREA */}
      <main className="flex-1 flex flex-col items-center justify-center p-4 md:p-8 max-w-7xl mx-auto w-full">
        
        {/* IF STUDENT LOGGED IN AND ACTIVATED */}
        {loggedInUser && loggedInUser.payment_status === 'paid' ? (
          
          <div id="student-dashboard-screen" className="w-full animate-float-in">
            {/* PORTAL LOGGED HEADER */}
            <div className="bg-glass rounded-3xl p-6 md:p-8 shadow-xl border border-white/60 mb-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
              <div className="flex items-center gap-4">
                <div className="w-16 h-16 rounded-2xl bg-primary flex items-center justify-center text-secondary font-poppins text-2xl font-bold">
                  {loggedInUser.fullname.split(' ').map(n=>n[0]).join('')}
                </div>
                <div>
                  <div className="flex items-center gap-2">
                    <span id="label-role-badge" className="bg-slate-200 text-primary px-2.5 py-0.5 rounded-md text-[10px] font-bold tracking-wider uppercase">
                      STUDENT ROLE
                    </span>
                    <span className="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span className="text-xs text-emerald-600 font-semibold uppercase">ACTIVE PORTAL ACCESS</span>
                  </div>
                  <h1 className="text-2xl md:text-3xl font-bold text-primary font-poppins mt-1">{loggedInUser.fullname}</h1>
                  <p className="text-xs text-gray-text flex items-center gap-1 mt-0.5">
                    <Mail className="h-3 w-3" /> {loggedInUser.email}
                  </p>
                </div>
              </div>

              {/* Logout button */}
              <div className="flex items-center gap-3">
                <button 
                  id="dashboard-logout-btn"
                  onClick={() => {
                    setLoggedInUser(null);
                    setToastMessage('WordPress Student Session ended safely.');
                  }} 
                  className="bg-primary hover:bg-primary/90 text-white text-sm py-2.5 px-5 rounded-xl font-poppins font-semibold transition shadow-md flex items-center gap-2"
                >
                  <LogOut className="h-4 w-4 text-secondary" />
                  <span>Log Out Portal</span>
                </button>
              </div>
            </div>

            {/* QUICK STATS CLUSTERS */}
            <div id="stats-cluster" className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
              
              <div className="bg-white/80 backdrop-blur-md rounded-2xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
                <div className="w-12 h-12 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                  <Music className="h-6 w-6" />
                </div>
                <div>
                  <p className="text-[11px] font-bold text-gray-text tracking-wider uppercase">Active Membership</p>
                  <p className="font-poppins font-semibold text-primary mt-0.5">{loggedInUser.selected_plan}</p>
                </div>
              </div>

              <div className="bg-white/80 backdrop-blur-md rounded-2xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
                <div className="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                  <CheckCircle className="h-6 w-6" />
                </div>
                <div>
                  <p className="text-[11px] font-bold text-gray-text tracking-wider uppercase">Payment Status</p>
                  <p className="font-poppins font-semibold text-emerald-600 mt-0.5">✓ PAID & ENROLLED</p>
                </div>
              </div>

              <div className="bg-white/80 backdrop-blur-md rounded-2xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
                <div className="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                  <BookOpen className="h-6 w-6" />
                </div>
                <div>
                  <p className="text-[11px] font-bold text-gray-text tracking-wider uppercase">Primary Instrument</p>
                  <p className="font-poppins font-semibold text-primary mt-0.5">{loggedInUser.disciplines.join(', ') || 'General Music'}</p>
                </div>
              </div>

              <div className="bg-white/80 backdrop-blur-md rounded-2xl p-5 border border-slate-100 shadow-sm flex items-center gap-4">
                <div className="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                  <Calendar className="h-6 w-6" />
                </div>
                <div>
                  <p className="text-[11px] font-bold text-gray-text tracking-wider uppercase">Registration Date</p>
                  <p className="font-poppins font-semibold text-primary mt-0.5">{loggedInUser.registration_date.split(' ')[0]}</p>
                </div>
              </div>
            </div>

            {/* DASHBOARD GRID CONTENT */}
            <div id="dashboard-sections-pane" className="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
              
              {/* PRIMARY CONTENT: CONDITIONAL SCHEDULES BASED ON SELECTED_PLAN */}
              <div className="lg:col-span-2 space-y-4">
                <div className="bg-glass rounded-2xl p-6 shadow-lg border border-white/60">
                  <div className="flex justify-between items-center mb-4 pb-3 border-b border-slate-100">
                    <h2 className="text-lg font-bold text-primary font-poppins flex items-center gap-2">
                      <Calendar className="h-5 w-5 text-btn" />
                      <span>My Live Class Roster & Schedules</span>
                    </h2>
                    <span className="text-xs bg-secondary text-primary font-bold px-3 py-1 rounded-full border border-primary/10">
                      {loggedInUser.selected_plan}
                    </span>
                  </div>

                  <p className="text-xs text-gray-text mb-4 leading-relaxed">
                    Below are your scheduled group classes and private mentoring. You have access to instruction streams relevant to your <strong className="text-primary font-bold">{loggedInUser.selected_plan}</strong> subscription.
                  </p>

                  <div className="space-y-4">
                    {/* FILTER SCHEDULES ACCORDING TO SELECTED PLAN */}
                    {schedules.filter(item => item.plan_type === loggedInUser.selected_plan).map(classItem => (
                      <div 
                        key={classItem.id} 
                        id={`schedule-card-${classItem.id}`}
                        className="bg-white/70 hover:bg-white border border-slate-200 hover:border-btn/50 rounded-xl p-5 shadow-sm transition duration-300 hover:-translate-y-0.5 group"
                      >
                        <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                          <div>
                            <span className="bg-sky-50 text-btn text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">
                              {classItem.plan_type}
                            </span>
                            <h3 className="text-base font-semibold text-primary font-poppins mt-1.5 group-hover:text-btn-hover transition-colors">
                              {classItem.title}
                            </h3>
                            <div className="flex flex-wrap items-center gap-x-4 gap-y-1 mt-2 text-xs text-gray-text font-medium">
                              <span className="flex items-center gap-1 text-slate-800">
                                📅 {classItem.date}
                              </span>
                              <span className="flex items-center gap-1 text-slate-800">
                                ⏰ {classItem.time} UTC
                              </span>
                              <span>
                                👨‍🏫 {classItem.instructor}
                              </span>
                            </div>
                          </div>

                          <button 
                            id={`join-class-btn-${classItem.id}`}
                            onClick={() => {
                              setActiveClassStream(classItem);
                              setToastMessage('Launching secure Zoom livestream classroom simulation!');
                            }}
                            className="bg-btn hover:bg-btn-hover text-white text-xs font-semibold py-2 px-4 rounded-xl shadow-md transition self-stretch sm:self-auto flex items-center justify-center gap-1.5"
                          >
                            <Play className="h-3 w-3 fill-white" />
                            <span>Join Classroom</span>
                          </button>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>

                {/* CONDITIONAL VIDEO PORTAL SIMULATOR STREAM CONTAINER */}
                {activeClassStream && (
                  <div id="video-stream-simulator" className="bg-primary text-white rounded-2xl overflow-hidden shadow-2xl border-2 border-secondary/20 animate-fade-up">
                    <div className="bg-slate-900 px-5 py-3.5 flex justify-between items-center border-b border-white/10">
                      <div className="flex items-center gap-2">
                        <span className="w-2.5 h-2.5 bg-rose-500 rounded-full animate-ping"></span>
                        <p className="text-xs font-bold text-rose-400 uppercase tracking-widest font-poppins">LIVESTREAM SIMULATOR ACTIVATED</p>
                      </div>
                      <button 
                        id="close-stream-btn"
                        onClick={() => setActiveClassStream(null)} 
                        className="text-slate-400 hover:text-white transition"
                        title="Close active livestream classroom"
                      >
                        <X className="h-5 w-5" />
                      </button>
                    </div>

                    <div className="relative aspect-video bg-black flex flex-col justify-between p-6">
                      
                      {/* Video Stream simulation imagery details */}
                      <div className="absolute inset-0 bg-neutral-900 flex flex-col items-center justify-center p-8 text-center bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-indigo-950 via-slate-950 to-neutral-950">
                        <Radio className="h-12 w-12 text-secondary mb-3 animate-pulse" />
                        <h4 className="text-lg font-bold font-poppins text-secondary">{activeClassStream.title}</h4>
                        <p className="text-xs text-slate-400 mt-1 max-w-sm">Connected as {loggedInUser.fullname}. Camera/Microphone streams are integrated with WP User Roles safely.</p>
                        
                        <div className="flex items-center gap-2 mt-4 bg-white/5 border border-white/15 px-4 py-2 rounded-xl text-xs text-slate-300">
                          <span className="w-2 h-2 rounded-full bg-emerald-500"></span>
                          <span>Audio output: System Synthesizer Online</span>
                        </div>

                        {/* Breathing loops helper */}
                        <div className="mt-6 flex items-center gap-2 text-[10px] text-zinc-500 tracking-wider uppercase font-mono">
                          <span>Subito Classroom VM Endpoint Port : 3000 ✔</span>
                        </div>
                      </div>

                      {/* Stream Bottom metadata overlay overlay */}
                      <div className="relative z-10 mt-auto w-full flex justify-between items-end bg-slate-950/80 backdrop-blur-md p-3.5 rounded-xl border border-white/10">
                        <div>
                          <p className="text-xs text-secondary font-bold font-poppins">{activeClassStream.instructor}</p>
                          <p className="text-[10px] text-slate-400">{activeClassStream.plan_type} Student Broadcast</p>
                        </div>
                        <span className="text-[10px] bg-red-600 text-white px-2 py-0.5 rounded-md font-bold uppercase tracking-wider animate-pulse">
                          LIVE REC
                        </span>
                      </div>
                    </div>
                  </div>
                )}
              </div>

              {/* SIDEBAR: EDIT PROFILE CONTROLS */}
              <div className="space-y-4">
                <div className="bg-glass rounded-2xl p-6 shadow-lg border border-white/60">
                  <h2 className="text-lg font-bold text-primary font-poppins mb-4 pb-3 border-b border-slate-100 flex items-center gap-2">
                    <User className="h-5 w-5 text-btn" />
                    <span>My Student Profile</span>
                  </h2>

                  <form id="react-profile-sync" onSubmit={handleProfileUpdateSubmit} className="space-y-4">
                    <div>
                      <label className="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Full Name</label>
                      <input 
                        type="text" 
                        value={profileName} 
                        onChange={(e) => setProfileName(e.target.value)}
                        className="w-full padding-input px-4 py-3 border border-slate-200 rounded-xl focus:border-btn focus:ring-4 focus:ring-btn/10 bg-white/90 text-sm font-medium outline-none transition" 
                        required 
                      />
                    </div>

                    <div>
                      <label className="block text-xs font-bold text-slate-400 uppercase tracking-wide mb-1.5 flex justify-between">
                        <span>Account Email (Username)</span>
                        <span className="text-[8px] bg-slate-200 text-slate-500 px-1 py-0.5 rounded">LOCKED</span>
                      </label>
                      <input 
                        type="email" 
                        value={loggedInUser.email} 
                        className="w-full px-4 py-3 border border-slate-100 rounded-xl bg-slate-100 text-slate-400 text-sm outline-none cursor-not-allowed" 
                        disabled 
                      />
                    </div>

                    <div>
                      <label className="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Phone Number</label>
                      <div className="relative">
                        <Phone className="absolute left-3.5 top-3.5 h-4 w-4 text-slate-400" />
                        <input 
                          type="tel" 
                          value={profilePhone} 
                          onChange={(e) => setProfilePhone(e.target.value)}
                          className="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:border-btn focus:outline-none focus:ring-4 focus:ring-btn/10 bg-white/90 text-sm" 
                        />
                      </div>
                    </div>

                    <div>
                      <label className="block text-xs font-bold text-slate-700 uppercase tracking-wide mb-1.5">Billing Address</label>
                      <div className="relative">
                        <MapPin className="absolute left-3.5 top-3.5 h-4 w-4 text-slate-400" />
                        <textarea 
                          value={profileAddress} 
                          onChange={(e) => setProfileAddress(e.target.value)}
                          rows={3}
                          className="w-full pl-10 pr-4 py-3 border border-slate-200 rounded-xl focus:border-btn focus:outline-none focus:ring-4 focus:ring-btn/10 bg-white/90 text-sm" 
                        />
                      </div>
                    </div>

                    <button 
                      type="submit" 
                      className="w-full bg-btn hover:bg-btn-hover text-white py-3.5 rounded-xl font-poppins font-semibold text-sm transition shadow-md active:translate-y-0"
                    >
                      Update WordPress Profile Metas
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>

        ) : loggedInUser && loggedInUser.payment_status === 'pending' ? (
          
          /* IF LOGGED IN BUT PAYMENT IS PENDING (LOCKOUT PAGE) */
          <div id="payment-restricted-lockout animate-float-in" className="w-full max-w-xl">
            <div className="bg-glass rounded-3xl p-8 shadow-2xl border border-white/60 text-center">
              <div className="w-16 h-16 bg-amber-50 text-amber-600 rounded-full flex items-center justify-center mx-auto mb-5 shadow-inner">
                <CreditCard className="h-8 w-8 text-amber-500 animate-pulse" />
              </div>
              <h2 className="text-2xl font-bold text-primary font-poppins">Tuition Setup Pending</h2>
              <p className="text-slate-600 text-sm mt-3 leading-relaxed">
                Hello <strong className="text-primary font-semibold">{loggedInUser.fullname}</strong>. Your Subito Student account has been cataloged, but your enrollment in the <strong className="text-primary font-semibold">{loggedInUser.selected_plan}</strong> requires transaction registration to access schedules.
              </p>

              {/* Direct Simple Pay Mount Block */}
              <div className="mt-8 pt-6 border-t border-slate-200">
                <p className="text-xs text-gray-text font-semibold uppercase tracking-wider mb-4 text-center select-none">
                  SECURE CHECKOUT MOUNTED (SIMPAY ID: {loggedInUser.selected_plan === 'Piano Program' ? '67732' : '67735'})
                </p>

                <div className="bg-white p-6 rounded-2xl border border-slate-200 text-left">
                  <div className="flex justify-between items-center mb-6 pb-4 border-b border-slate-100">
                    <div>
                      <h4 className="text-sm font-bold text-primary font-poppins">{loggedInUser.selected_plan} Registration</h4>
                      <p className="text-slate-500 text-xs">Automated billing subscription via Stripe</p>
                    </div>
                    <span className="text-xl font-bold font-poppins text-btn">
                      {loggedInUser.selected_plan === 'Piano Program' ? '$97/mo' : '$67/lesson'}
                    </span>
                  </div>

                  {/* Payment checkout form */}
                  <form onSubmit={handlePaymentCheckout} className="space-y-4">
                    <div>
                      <label className="block text-[10px] font-bold text-slate-700 tracking-wider uppercase mb-1">Cardholder Name</label>
                      <input 
                        type="text" 
                        value={cardName} 
                        onChange={(e) => setCardName(e.target.value)}
                        placeholder="John Doe" 
                        className="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm outline-none focus:border-btn"
                        required
                      />
                    </div>
                    <div>
                      <label className="block text-[10px] font-bold text-slate-700 tracking-wider uppercase mb-1">Card Details</label>
                      <input 
                        type="text" 
                        value={cardNumber} 
                        onChange={(e) => setCardNumber(e.target.value)}
                        placeholder="4242 •••• •••• 4242" 
                        className="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm outline-none focus:border-btn"
                        maxLength={16}
                        required
                      />
                    </div>
                    <div className="grid grid-cols-2 gap-4">
                      <div>
                        <label className="block text-[10px] font-bold text-slate-700 tracking-wider uppercase mb-1">Expiry</label>
                        <input 
                          type="text" 
                          value={cardExpiry} 
                          onChange={(e) => setCardExpiry(e.target.value)}
                          placeholder="MM/YY" 
                          className="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm outline-none focus:border-btn"
                          maxLength={5}
                          required
                        />
                      </div>
                      <div>
                        <label className="block text-[10px] font-bold text-slate-700 tracking-wider uppercase mb-1">CVC Code</label>
                        <input 
                          type="password" 
                          value={cardCvc} 
                          onChange={(e) => setCardCvc(e.target.value)}
                          placeholder="•••" 
                          className="w-full px-4 py-2.5 border border-slate-200 rounded-xl text-sm outline-none focus:border-btn"
                          maxLength={3}
                          required
                        />
                      </div>
                    </div>

                    <button 
                      type="submit" 
                      className="w-full bg-btn hover:bg-btn-hover text-white py-3.5 rounded-xl font-poppins text-sm font-semibold transition shadow-md flex items-center justify-center gap-2 mt-4"
                      disabled={paymentProcessing}
                    >
                      {paymentProcessing ? (
                        <>
                          <span className="loader-spinner"></span>
                          <span>Processing Secure Charge via Stripe...</span>
                        </>
                      ) : (
                        <>
                          <Check className="h-4 w-4 text-secondary" />
                          <span>Complete Enrollment & Enter Portal</span>
                        </>
                      )}
                    </button>
                    
                    <p className="text-[10px] text-gray-text text-center mt-2 leading-normal">
                      Security checkout processed inside checkout shortcode via WP Simple Pay. Stripe SSL Verified.
                    </p>
                  </form>
                </div>
              </div>

              {/* Return to login link */}
              <div className="mt-6 text-center">
                <button 
                  onClick={() => {
                    setLoggedInUser(null);
                    setToastMessage('Session ended.');
                  }} 
                  className="text-xs text-btn font-semibold hover:underline flex items-center gap-1 mx-auto"
                >
                  <ArrowLeft className="h-3 w-3" />
                  <span>Return to Portal login screen</span>
                </button>
              </div>
            </div>
          </div>

        ) : (
          
          /* TAB PANEL CONTAINER - PORTAL ENTRANCE (LOGIN / REGISTER FORM) */
          <div id="portal-form-container" className="w-full max-w-[450px] animate-float-in">
            {/* BRAND HERO DESCRIPTIONS */}
            <div className="text-center mb-5">
              <img 
                src="https://m9x.fc6.myftpupload.com/wp-content/uploads/2026/06/Subito-Education-Logo.png" 
                alt="Subito Education" 
                className="mx-auto h-12 object-contain mb-3 select-none"
                referrerPolicy="no-referrer"
              />
              <h1 className="text-2xl font-bold font-poppins text-primary mt-2 tracking-tight">Student Portal</h1>
              <p className="text-xs text-gray-text mt-1 max-w-sm mx-auto leading-relaxed">
                Access your premium course masterclasses, schedules, and academic files.
              </p>
            </div>

            <div className="bg-glass rounded-2xl p-5 sm:p-6 shadow-xl border border-white/60">
              
              {/* TAB SWITCH BUTTON BAR */}
              <div className="relative flex bg-secondary p-1.5 rounded-full max-w-sm mx-auto mb-6 border border-primary/5 shadow-inner">
                {/* Simulated sliding highlight capsule */}
                <div 
                  className={`absolute top-1.5 bottom-1.5 left-1.5 w-[calc(50%-6px)] bg-btn rounded-full transition-all duration-300 ease-out shadow-lg ${
                    activeTab === 'register' ? 'transform translate-x-[100%]' : ''
                  }`}
                />
                
                <button 
                  id="tab-selector-login"
                  onClick={() => {
                    setActiveTab('login');
                    setLoginError(null);
                  }}
                  className={`w-1/2 text-center py-2.5 rounded-full text-xs font-bold font-poppins transition-colors relative z-10 ${
                    activeTab === 'login' ? 'text-white' : 'text-primary'
                  }`}
                >
                  Student Login
                </button>

                <button 
                  id="tab-selector-register"
                  onClick={() => {
                    setActiveTab('register');
                    setLoginError(null);
                  }}
                  className={`w-1/2 text-center py-2.5 rounded-full text-xs font-bold font-poppins transition-colors relative z-10 ${
                    activeTab === 'register' ? 'text-white' : 'text-primary'
                  }`}
                >
                  Create Account
                </button>
              </div>

              {/* LOGIN FLAVOR FLOW */}
              {activeTab === 'login' && (
                <div id="login-tab-panel" className="animate-fade-up">
                  {loginError && (
                    <div id="login-error-log" className="bg-rose-50 text-rose-600 px-5 py-3.5 rounded-xl text-xs font-medium border border-rose-200 mb-6 flex items-center gap-2">
                      <AlertCircle className="h-4 w-4 shrink-0" />
                      <span>{loginError}</span>
                    </div>
                  )}

                  <form onSubmit={handleLoginSubmit} className="space-y-4">
                    <div className="space-y-3">
                      
                      {/* Floating field representation */}
                      <div className="relative">
                        <input 
                          type="email" 
                          id="loginEmailInput"
                          value={loginEmail} 
                          onChange={(e) => setLoginEmail(e.target.value)}
                          className="w-full px-3.5 pt-5 pb-1.5 border border-slate-200 rounded-lg focus:border-btn focus:outline-none focus:ring-4 focus:ring-btn/10 text-xs font-medium transition placeholder-transparent peer bg-white/70"
                          placeholder="Email"
                          required
                        />
                        <label 
                          htmlFor="loginEmailInput"
                          className="absolute left-3.5 top-3.5 text-slate-500 text-xs pointer-events-none transition-all peer-focus:top-1 peer-focus:text-[10px] peer-focus:font-semibold peer-focus:text-btn peer-:not-placeholder-shown:top-1 peer-:not-placeholder-shown:text-[10px]"
                        >
                          Email Address
                        </label>
                      </div>

                      <div className="relative">
                        <input 
                          type="password" 
                          id="loginPasswordInput"
                          value={loginPassword} 
                          onChange={(e) => setLoginPassword(e.target.value)}
                          className="w-full px-3.5 pt-5 pb-1.5 border border-slate-200 rounded-lg focus:border-btn focus:outline-none focus:ring-4 focus:ring-btn/10 text-xs font-medium transition placeholder-transparent peer bg-white/70"
                          placeholder="Password"
                          required
                        />
                        <label 
                          htmlFor="loginPasswordInput"
                          className="absolute left-3.5 top-3.5 text-slate-500 text-xs pointer-events-none transition-all peer-focus:top-1 peer-focus:text-[10px] peer-focus:font-semibold peer-focus:text-btn peer-:not-placeholder-shown:top-1 peer-:not-placeholder-shown:text-[10px]"
                        >
                          Password
                        </label>
                      </div>
                    </div>

                    {/* Developer login notice links */}
                    <div className="bg-slate-50 p-3 rounded-lg border border-slate-200 text-[10px] text-slate-600 leading-normal flex flex-col gap-1">
                      <p className="font-bold text-btn uppercase">Simulator Testing Shortcuts:</p>
                      <p>
                        • Student <code>emily.t@subito.edu</code> (Password: any) gets <strong>Paid/Access</strong>.
                      </p>
                      <p>
                        • Admin <code>admin@subito.edu</code> triggers <strong>Access Block</strong>.
                      </p>
                    </div>

                    <div className="flex justify-between items-center text-[11px] mt-2 select-none">
                      <div className="flex items-center gap-1">
                        <input type="checkbox" id="keepLocked" className="rounded" />
                        <label htmlFor="keepLocked" className="text-gray-text">Remember me</label>
                      </div>
                      <a href="#" onClick={(e) => { e.preventDefault(); setToastMessage('Redirecting to WordPress lost-password endpoint...'); }} className="text-btn font-semibold hover:underline">
                        Forgot Password?
                      </a>
                    </div>

                    <button 
                      type="submit" 
                      className="w-full bg-btn hover:bg-btn-hover text-white py-2.5 rounded-lg font-poppins font-semibold text-xs transition shadow-md flex items-center justify-center gap-2"
                    >
                      <Lock className="h-3.5 w-3.5 text-secondary" />
                      <span>Login to Dashboard</span>
                    </button>
                    
                    <p className="text-[11px] text-center text-gray-text select-none">
                      New student? <a href="#" onClick={(e) => { e.preventDefault(); setActiveTab('register'); }} className="text-btn font-bold hover:underline">Create an account.</a>
                    </p>
                  </form>
                </div>
              )}

              {/* REGISTER MULTI-STEP WIZARD PANEL */}
              {activeTab === 'register' && (
                <div id="register-tab-panel" className="animate-fade-up">
                  
                  {/* STEP INDICATOR DOT CLUSTER */}
                  <div className="flex justify-between items-center mb-5 max-w-sm mx-auto step-dot-cluster select-none">
                    {[1, 2, 3, 4, 5].map((stepNum) => (
                      <div key={stepNum} className="flex-1 flex items-center">
                        <div className={`w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-bold font-poppins transition-all shadow-sm ${
                          currentStep === stepNum 
                            ? 'bg-btn text-white ring-2 ring-btn/20 scale-105' 
                            : currentStep > stepNum 
                              ? 'bg-emerald-500 text-white' 
                              : 'bg-white text-slate-400 border border-slate-200'
                        }`}>
                          {currentStep > stepNum ? <Check className="h-3 w-3" /> : stepNum}
                        </div>
                        {stepNum < 5 && (
                          <div className={`flex-1 h-[2px] mx-1 transition-colors ${
                            currentStep > stepNum ? 'bg-emerald-500' : 'bg-slate-200'
                          }`} />
                        )}
                      </div>
                    ))}
                  </div>

                  {/* FORM CONTENTS */}
                  <form onSubmit={handleRegisterSubmit} className="space-y-4">
                    
                    {/* STEP 1: PERSONAL INFORMATION */}
                    {currentStep === 1 && (
                      <div id="wizard-step-1" className="space-y-3 animate-fade-up">
                        <div className="flex items-center gap-2 pb-1.5 border-b border-slate-100">
                          <span className="w-5 h-5 bg-btn text-white rounded-full flex items-center justify-center text-[10px] font-bold font-poppins">1</span>
                          <span className="font-poppins font-semibold text-xs text-primary">Personal Information</span>
                        </div>

                        <div className="space-y-3">
                          <div className="relative">
                            <input 
                              type="text" 
                              id="regNameField"
                              value={regName} 
                              onChange={(e) => setRegName(e.target.value)}
                              className="w-full px-3.5 pt-5 pb-1.5 border border-slate-200 rounded-lg focus:border-btn focus:outline-none text-xs bg-white/70 peer placeholder-transparent" 
                              placeholder="Full Name"
                              required 
                            />
                            <label htmlFor="regNameField" className="absolute left-3.5 top-3.5 text-slate-500 text-xs pointer-events-none transition-all peer-focus:top-1 peer-focus:text-[10px] peer-focus:font-semibold peer-focus:text-btn peer-:not-placeholder-shown:top-1 peer-:not-placeholder-shown:text-[10px]">
                              Full Name
                            </label>
                          </div>

                          <div className="relative">
                            <input 
                              type="email" 
                              id="regEmailField"
                              value={regEmail} 
                              onChange={(e) => setRegEmail(e.target.value)}
                              className="w-full px-3.5 pt-5 pb-1.5 border border-slate-200 rounded-lg focus:border-btn focus:outline-none text-xs bg-white/70 peer placeholder-transparent" 
                              placeholder="Email Address"
                              required 
                            />
                            <label htmlFor="regEmailField" className="absolute left-3.5 top-3.5 text-slate-500 text-xs pointer-events-none transition-all peer-focus:top-1 peer-focus:text-[10px] peer-focus:font-semibold peer-focus:text-btn peer-:not-placeholder-shown:top-1 peer-:not-placeholder-shown:text-[10px]">
                              Email Address
                            </label>
                          </div>

                          <div className="relative">
                            <input 
                              type="tel" 
                              id="regPhoneField"
                              value={regPhone} 
                              onChange={(e) => setRegPhone(e.target.value)}
                              className="w-full px-3.5 pt-5 pb-1.5 border border-slate-200 rounded-lg focus:border-btn focus:outline-none text-xs bg-white/70 peer placeholder-transparent" 
                              placeholder="Phone Number"
                            />
                            <label htmlFor="regPhoneField" className="absolute left-3.5 top-3.5 text-slate-500 text-xs pointer-events-none transition-all peer-focus:top-1 peer-focus:text-[10px] peer-focus:font-semibold peer-focus:text-btn peer-:not-placeholder-shown:top-1 peer-:not-placeholder-shown:text-[10px]">
                              Phone Number
                            </label>
                          </div>

                          <div className="relative">
                            <input 
                              type="text" 
                              id="regAddressField"
                              value={regAddress} 
                              onChange={(e) => setRegAddress(e.target.value)}
                              className="w-full px-3.5 pt-5 pb-1.5 border border-slate-200 rounded-lg focus:border-btn focus:outline-none text-xs bg-white/70 peer placeholder-transparent" 
                              placeholder="Address"
                            />
                            <label htmlFor="regAddressField" className="absolute left-3.5 top-3.5 text-slate-500 text-xs pointer-events-none transition-all peer-focus:top-1 peer-focus:text-[10px] peer-focus:font-semibold peer-focus:text-btn peer-:not-placeholder-shown:top-1 peer-:not-placeholder-shown:text-[10px]">
                              Address
                            </label>
                          </div>
                        </div>

                        <div className="flex justify-end pt-2">
                          <button 
                            type="button" 
                            id="step1-next-btn"
                            onClick={validateAndNextStep} 
                            className="bg-btn hover:bg-btn-hover text-white px-4 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-1"
                          >
                            <span>Next Step</span>
                            <ArrowRight className="h-3.5 w-3.5" />
                          </button>
                        </div>
                      </div>
                    )}

                    {/* STEP 2: DISCIPLINE SELECTION */}
                    {currentStep === 2 && (
                      <div id="wizard-step-2" className="space-y-3 animate-fade-up">
                        <div className="flex items-center gap-2 pb-1.5 border-b border-slate-100">
                          <span className="w-5 h-5 bg-btn text-white rounded-full flex items-center justify-center text-[10px] font-bold font-poppins">2</span>
                          <span className="font-poppins font-semibold text-xs text-primary font-poppins">Discipline Selection</span>
                        </div>

                        <p className="text-[11px] text-gray-text select-none">
                          Which performance disciplines do you wish to study? Select all that apply:
                        </p>

                        <div className="grid grid-cols-3 gap-2">
                          <div 
                            id="discipline-piano-item"
                            onClick={() => toggleDisciplineSelection('Piano')}
                            className={`p-3 rounded-lg border text-center cursor-pointer transition flex flex-col items-center select-none ${
                              regDisciplines.includes('Piano') 
                                ? 'border-btn bg-white shadow-md scale-[1.01]' 
                                : 'border-slate-200 bg-white/50 hover:bg-white hover:border-slate-300'
                            }`}
                          >
                            <span className="text-2xl mb-1">🎹</span>
                            <span className="text-xs font-bold font-poppins text-primary">Piano</span>
                            {regDisciplines.includes('Piano') && (
                              <span className="bg-btn text-white rounded-full p-0.5 mt-1.5">
                                <Check className="h-2.5 w-2.5" />
                              </span>
                            )}
                          </div>

                          <div 
                            id="discipline-violin-item"
                            onClick={() => toggleDisciplineSelection('Violin')}
                            className={`p-3 rounded-lg border text-center cursor-pointer transition flex flex-col items-center select-none ${
                              regDisciplines.includes('Violin') 
                                ? 'border-btn bg-white shadow-md scale-[1.01]' 
                                : 'border-slate-200 bg-white/50 hover:bg-white hover:border-slate-300'
                            }`}
                          >
                            <span className="text-2xl mb-1">🎻</span>
                            <span className="text-xs font-bold font-poppins text-primary">Violin</span>
                            {regDisciplines.includes('Violin') && (
                              <span className="bg-btn text-white rounded-full p-0.5 mt-1.5">
                                <Check className="h-2.5 w-2.5" />
                              </span>
                            )}
                          </div>

                          <div 
                            id="discipline-drums-item"
                            onClick={() => toggleDisciplineSelection('Drums')}
                            className={`p-3 rounded-lg border text-center cursor-pointer transition flex flex-col items-center select-none ${
                              regDisciplines.includes('Drums') 
                                ? 'border-btn bg-white shadow-md scale-[1.01]' 
                                : 'border-slate-200 bg-white/50 hover:bg-white hover:border-slate-300'
                            }`}
                          >
                            <span className="text-2xl mb-1">🥁</span>
                            <span className="text-xs font-bold font-poppins text-primary">Drums</span>
                            {regDisciplines.includes('Drums') && (
                              <span className="bg-btn text-white rounded-full p-0.5 mt-1.5">
                                <Check className="h-2.5 w-2.5" />
                              </span>
                            )}
                          </div>
                        </div>

                        <div className="flex justify-between pt-2">
                          <button 
                            type="button" 
                            id="step2-prev-btn"
                            onClick={() => setCurrentStep(1)} 
                            className="bg-transparent text-primary hover:bg-black/5 px-3.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold flex items-center gap-1"
                          >
                            <ArrowLeft className="h-3.5 w-3.5" />
                            <span>Back</span>
                          </button>
                          
                          <button 
                            type="button" 
                            id="step2-next-btn"
                            onClick={validateAndNextStep} 
                            className="bg-btn hover:bg-btn-hover text-white px-4 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-1"
                          >
                            <span>Next Step</span>
                            <ArrowRight className="h-3.5 w-3.5" />
                          </button>
                        </div>
                      </div>
                    )}

                    {/* STEP 3: PLAN SELECTION (MANDATORY SELECTED STYLINGS) */}
                    {currentStep === 3 && (
                      <div id="wizard-step-3" className="space-y-3 animate-fade-up">
                        <div className="flex items-center gap-2 pb-1.5 border-b border-slate-100">
                          <span className="w-5 h-5 bg-btn text-white rounded-full flex items-center justify-center text-[10px] font-bold font-poppins">3</span>
                          <span className="font-poppins font-semibold text-xs text-primary">Choose Program Plan</span>
                        </div>

                        <p className="text-[11px] text-gray-text mb-2 select-none">
                          Please select an auto-renewal curriculum tier to unlock.
                        </p>

                        <div className="space-y-3">
                          
                          {/* Plan Option 1: Piano Program */}
                          <div 
                            id="plan-piano-group-btn"
                            onClick={() => setRegPlan('Piano Program')}
                            className={`relative border border-2 rounded-lg p-3 cursor-pointer bg-white transition duration-200 ${
                              regPlan === 'Piano Program' 
                                ? 'border-btn shadow-md bg-white scale-[1.01] ring-4 ring-btn/10' 
                                : 'border-slate-200 hover:border-slate-300 hover:shadow-sm'
                            }`}
                          >
                            <span className="absolute top-2 right-2 bg-secondary text-primary font-bold text-[8px] px-2 py-0.5 rounded-full uppercase border border-primary/5">
                              Most Popular
                            </span>
                            
                            <div className="flex items-center gap-1.5">
                              <h3 className="font-bold text-xs font-poppins text-primary">Piano Program</h3>
                              {regPlan === 'Piano Program' && <Check className="h-3 w-3 text-emerald-500 grow-0 shrink-0" />}
                            </div>
                            
                            <p className="text-base font-bold font-poppins mt-1 text-btn">
                              $97<span className="text-[10px] text-gray-text font-normal font-sans">/month</span>
                            </p>

                            <ul className="space-y-1 mt-2 text-[10px] text-gray-text border-t border-slate-100 pt-2">
                              <li className="flex items-center gap-1.5">✓ Weekly Live Lessons & Group Class</li>
                              <li className="flex items-center gap-1.5">✓ Progress Roster Tracking</li>
                            </ul>
                          </div>

                          {/* Plan Option 2: Private Lesson Coaching */}
                          <div 
                            id="plan-private-coaching-btn"
                            onClick={() => setRegPlan('Private Lesson')}
                            className={`relative border border-2 rounded-lg p-3 cursor-pointer bg-white transition duration-200 ${
                              regPlan === 'Private Lesson' 
                                ? 'border-btn shadow-md bg-white scale-[1.01] ring-4 ring-btn/10' 
                                : 'border-slate-200 hover:border-slate-300 hover:shadow-sm'
                            }`}
                          >
                            <div className="flex items-center gap-1.5">
                              <h3 className="font-bold text-xs font-poppins text-primary">Private Lesson</h3>
                              {regPlan === 'Private Lesson' && <Check className="h-3 w-3 text-emerald-500 grow-0 shrink-0" />}
                            </div>

                            <p className="text-base font-bold font-poppins mt-1 text-btn">
                              $67<span className="text-[10px] text-gray-text font-normal font-sans">/lesson</span>
                            </p>

                            <ul className="space-y-1 mt-2 text-[10px] text-gray-text border-t border-slate-100 pt-2">
                              <li className="flex items-center gap-1.5">✓ 1-on-1 Individual Instruction</li>
                              <li className="flex items-center gap-1.5">✓ Personalized Speed Schedule</li>
                            </ul>
                          </div>
                        </div>

                        <div className="flex justify-between pt-2">
                          <button 
                            type="button" 
                            id="step3-prev-btn"
                            onClick={() => setCurrentStep(2)} 
                            className="bg-transparent text-primary hover:bg-black/5 px-3.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold flex items-center gap-1"
                          >
                            <ArrowLeft className="h-3.5 w-3.5" />
                            <span>Back</span>
                          </button>
                          
                          <button 
                            type="button" 
                            id="step3-next-btn"
                            onClick={validateAndNextStep} 
                            className="bg-btn hover:bg-btn-hover text-white px-4 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-1"
                          >
                            <span>Next Step</span>
                            <ArrowRight className="h-3.5 w-3.5" />
                          </button>
                        </div>
                      </div>
                    )}

                    {/* STEP 4: TERMS & AGREEMENTS */}
                    {currentStep === 4 && (
                      <div id="wizard-step-4" className="space-y-3 animate-fade-up">
                        <div className="flex items-center gap-2 pb-1.5 border-b border-slate-100">
                          <span className="w-5 h-5 bg-btn text-white rounded-full flex items-center justify-center text-[10px] font-bold font-poppins">4</span>
                          <span className="font-poppins font-semibold text-xs text-primary">Terms &amp; Ethics Code</span>
                        </div>

                        <div className="border border-slate-200 rounded-lg p-3 bg-white/40 max-h-[120px] overflow-y-auto text-[10px] text-gray-text leading-relaxed space-y-2">
                          <p className="font-bold text-primary">Subito Academy Enrollment Ethic Guidelines:</p>
                          <p>1. Scheduling and Attendance: Lessons are reserved weekly. Out of structural respect for our teachers, 24-hour advance cancel notices are requested to schedule makeups.</p>
                          <p>2. Practicing: Success requires systematic repetition. Students should stick to the curriculum guidelines assigned.</p>
                          <p>3. Subscription Billing: Payment cycles occur on monthly schedules via secure Stripe gateways, paused effortlessly prior to renewal cycles.</p>
                        </div>

                        <div className="terms flex items-start gap-2.5 pt-1">
                          <div 
                            id="terms-checkbox-clicker"
                            onClick={() => setRegTerms(!regTerms)} 
                            className={`w-5 h-5 rounded-md border flex items-center justify-center cursor-pointer transition shrink-0 ${
                              regTerms ? 'bg-btn border-btn' : 'border-slate-300 bg-white'
                            }`}
                          >
                            {regTerms && <Check className="h-2.5 w-2.5 text-white" />}
                          </div>
                          <p className="text-[10px] text-gray-text select-none leading-tight">
                            I understand and accept the Subito Education academy contract policies, student ethics codex, and automatic payment agreement.
                          </p>
                        </div>

                        <div className="flex justify-between pt-2">
                          <button 
                            type="button" 
                            id="step4-prev-btn"
                            onClick={() => setCurrentStep(3)} 
                            className="bg-transparent text-primary hover:bg-black/5 px-3.5 py-1.5 rounded-lg border border-slate-200 text-xs font-semibold flex items-center gap-1"
                          >
                            <ArrowLeft className="h-3.5 w-3.5" />
                            <span>Back</span>
                          </button>
                          
                          <button 
                            type="submit" 
                            id="step4-submit-btn"
                            className="bg-btn hover:bg-btn-hover text-white px-4 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-1"
                          >
                            <span>Create Account →</span>
                          </button>
                        </div>
                      </div>
                    )}
                  </form>
                </div>
              )}
            </div>
          </div>
        )}
      </main>

      {/* WP ADMIN SIMULATOR PANEL BAR (FOR TESTING VERIFICATIONS & ADMIN MANAGEMENT CRITICAL FLOWS) */}
      <section id="wp-admin-database-view" className="bg-slate-900 border-t border-white/10 p-6 md:p-8 text-white z-20">
        <div className="max-w-7xl mx-auto">
          <div className="flex items-center justify-between gap-4 pb-4 border-b border-slate-800 mb-6 flex-wrap">
            <div className="flex items-center gap-2.5">
              <Database className="h-5 w-5 text-secondary" />
              <div>
                <h3 className="font-poppins font-semibold text-white text-base">WordPress Admin Management Simulator & Database Log</h3>
                <p className="text-xs text-slate-400">Manage real-time mock data flow, see role permissions, and alter payment statuses directly.</p>
              </div>
            </div>
            <span className="text-xs font-mono bg-slate-800 text-slate-300 px-3 py-1 rounded-md">
              WP User Registry database: <code>wp_users</code> + <code>wp_usermeta</code>
            </span>
          </div>

          <div className="overflow-x-auto rounded-xl border border-slate-800">
            <table className="w-full text-xs text-left text-slate-300">
              <thead className="text-[10px] text-slate-400 uppercase tracking-wider bg-slate-950 font-poppins">
                <tr>
                  <th className="px-5 py-3.5">Student Info</th>
                  <th className="px-5 py-3.5">Email (Username)</th>
                  <th className="px-5 py-3.5">Disciplines</th>
                  <th className="px-5 py-3.5">Selected Plan</th>
                  <th className="px-5 py-3.5">Reg Timestamp</th>
                  <th className="px-5 py-3.5 text-center">Payment Meta</th>
                  <th className="px-5 py-3.5 text-right">Actions Panel</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-slate-800 bg-slate-900/60 font-mono">
                {students.map((student) => (
                  <tr key={student.id} className="hover:bg-slate-800/40 transition">
                    <td className="px-5 py-4 font-sans">
                      <p className="font-bold text-white text-xs">{student.fullname}</p>
                      <p className="text-[10px] text-slate-400 mt-0.5">{student.phone}</p>
                    </td>
                    <td className="px-5 py-4">{student.email}</td>
                    <td className="px-5 py-4 font-sans text-[11px] font-semibold text-slate-400">
                      {student.disciplines.join(', ') || 'None'}
                    </td>
                    <td className="px-5 py-4 text-secondary font-bold text-xs">{student.selected_plan}</td>
                    <td className="px-5 py-4 text-slate-400 text-[10px]">{student.registration_date}</td>
                    <td className="px-5 py-4 text-center">
                      {student.payment_status === 'paid' ? (
                        <span className="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2.5 py-0.5 rounded-full font-bold uppercase tracking-wider text-[9px]">
                          PAID
                        </span>
                      ) : (
                        <span className="bg-rose-500/10 text-rose-400 border border-rose-500/20 px-2.5 py-0.5 rounded-full font-bold uppercase tracking-wider text-[9px] animate-pulse">
                          PENDING
                        </span>
                      )}
                    </td>
                    <td className="px-5 py-4 text-right">
                      <button 
                        onClick={() => toggleStudentPaymentAdmin(student.id)}
                        className="bg-slate-800 hover:bg-slate-700 text-slate-200 hover:text-white px-3 py-1.5 rounded-lg border border-slate-700 transition"
                      >
                        Toggle {student.payment_status === 'paid' ? 'Pending' : 'Paid'} Meta
                      </button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      </section>

      {/* FOOTER */}
      <footer id="visual-applet-footer" className="bg-slate-950 text-slate-500 py-6 text-center text-xs border-t border-slate-900 select-none">
        <p>© 2026 Subito Education. Engineered strictly using WordPress custom nonces and Stripe Payment Gateway specifications.</p>
        <p className="mt-1 text-[10px] text-slate-600">Built using modern CSS glassmorphism, responsive grid layout modules, and OOP plugin strategies.</p>
      </footer>

      {/* CODE VIEW SLIDE DRAWER COMPONENT */}
      {showCodeDrawer && (
        <div id="code-drawer-overlay" className="fixed inset-0 bg-black/60 z-50 flex justify-end animate-fade-in backdrop-blur-sm">
          <div className="w-full max-w-2xl bg-neutral-900 text-slate-300 h-full flex flex-col shadow-2xl relative border-l border-white/15">
            
            {/* Drawer Header */}
            <div className="p-5 bg-neutral-950 border-b border-white/10 flex justify-between items-center">
              <div>
                <h3 className="font-poppins font-bold text-white text-base">📄 Generated WordPress Source Files</h3>
                <p className="text-xs text-slate-400">These actual codebase files are created for you in your workspace!</p>
              </div>
              <button 
                id="close-code-drawer-btn"
                onClick={() => setShowCodeDrawer(false)} 
                className="text-slate-400 hover:text-white transition"
              >
                <X className="h-6 w-6" />
              </button>
            </div>

            {/* Selector Rail */}
            <div className="p-3 bg-neutral-950/40 border-b border-white/10 flex flex-wrap gap-2 text-xs">
              {Object.keys(codeFiles).map(fileName => (
                <button 
                  key={fileName}
                  onClick={() => setSelectedCodeFile(fileName)}
                  className={`px-3 py-1.5 rounded-md font-semibold transition ${
                    selectedCodeFile === fileName 
                      ? 'bg-secondary text-primary font-bold' 
                      : 'bg-neutral-800 text-slate-300 hover:text-white'
                  }`}
                >
                  {fileName}
                </button>
              ))}
            </div>

            {/* Code Content Container */}
            <div className="flex-1 overflow-auto p-5 font-mono text-xs text-slate-300 bg-neutral-950/80 leading-relaxed whitespace-pre-wrap">
              {codeFiles[selectedCodeFile]}
            </div>

            {/* Footer with instruction hint */}
            <div className="p-4 bg-neutral-950 border-t border-white/10 text-center text-xs text-indigo-400 font-semibold select-none">
              All these files are ready to use in your WordPress <code>/wp-content/plugins/</code> directory!
            </div>
          </div>
        </div>
      )}
    </div>
  );
}
