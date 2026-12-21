<?php

/**
 * Data: Assessments (demo)
 * Purpose: Statuses, care plan decisions, rules and fictional seed assessments for the doctor review queue.
 * Structure: signed_in (demo doctor ID for Mine), account_client, clients (extra client records), rules,
 *            prescription (Care Plan form limits and prescription statuses),
 *            statuses, decisions, plan_parts, renewal (photo angles), consultation (modes and WhatsApp text),
 *            outcomes (review form
 *            actions), answer_groups and answer_labels (review page:
 *            short label and group per quiz question ID; the full question shows in a tooltip), flags
 *            ("<question ID>:<option>" => tooltip text for options to check first),
 *            photo_views, demo_reply, records.
 *            Seed dates are day offsets from today, so the queue always shows recent work.
 *            answers use option values from includes/assessment-quiz-data.php (string or list of values).
 *            thread: doctor questions in order; about lists the quiz question IDs asked about ([] if general);
 *            reply '' means the client has not answered yet.
 *            replied: the client answered the last question; the case is back In Review.
 *            message: shown to the client with the decision. notes: internal, staff only.
 *            prescription (decision prescription): items (product_id, dosage, supply_days), refills, valid_months,
 *            used (orders placed; default 0); issued on decided_on. products: recommended product IDs (any plan).
 *            consultation: mode (clinic | video), status (pending | done), done_on offset, message (outcome).
 *            One record per client (docs/flow-assessment.md, Target model). The top level is the current round;
 *            rounds lists earlier rounds (same round fields, plus the answers they were decided on), oldest first.
 *            round_reason: new (default), concern, renewal or returning. A Reviewed round becomes the next plan
 *            version, and its prescription is RX-<number> for Plan v1, RX-<number>-<version> after.
 * Flow and rules: docs/flow-assessment.md.
 * Used by: includes/assessments-state.php.
 */

return [
  // Demo identity until staff sign-in exists. Mine lists cases claimed by this doctor.
  'signed_in'       => 'rujhan',
  // The signed-in client on /account (live). Their latest assessment shows above their orders there, and
  // their replies post back to this session.
  'account_client' => 'CL-2001',
  // Clients missing from includes/dashboard-clients-data.php (same fields).
  'clients'        => [],
  'rules'           => [
    'reviewed_days' => 14,
    'text_max'      => 1000,
    // Workflow Desk: days since submission before an open case shows as warm, late or critical.
    // Placeholder values until the clinic agrees an SLA. Late and critical count as running late.
    'waiting_days'  => ['warm' => 3, 'late' => 5, 'critical' => 7],
  ],
  // Prescription limits on the Care Plan form. It expires when the refills are used or after valid_months.
  'prescription'    => [
    'refills_default' => 5,
    'refills_max'     => 12,
    'supply_max'      => 180,
    'dosage_max'      => 200,
    'months_default'  => 6,
    'months'          => [3, 6, 12],
    // ready: issued, not ordered. active: ordered, orders left. expired: no orders left or past valid_until.
    'statuses'        => [
      'ready'   => ['label' => 'Ready to Order', 'tone' => 'positive'],
      'active'  => ['label' => 'Active', 'tone' => 'info'],
      'expired' => ['label' => 'Expired', 'tone' => 'neutral'],
      'stopped' => ['label' => 'Stopped', 'tone' => 'negative'],
    ],
  ],
  'statuses'        => [
    'new'          => ['label' => 'New', 'tone' => 'info'],
    'in_review'    => ['label' => 'In Review', 'tone' => 'info'],
    'awaiting'     => ['label' => 'Awaiting Client', 'tone' => 'attention'],
    'reviewed'     => ['label' => 'Reviewed', 'tone' => 'positive'],
    'not_suitable' => ['label' => 'Not Suitable', 'tone' => 'neutral'],
  ],
  // Plan type, derived from the Care Plan switches: prescription if it has prescription items, basic if it has
  // only recommended products, consultation if it has only a consultation.
  'decisions'       => [
    'prescription' => 'Prescription',
    'basic'        => 'Basic Products Only',
    'consultation' => 'Consultation',
  ],
  // Care Plan parts, joined with " + " for the plan label (e.g. "Prescription + Video Call").
  'plan_parts'      => [
    'prescription' => 'Prescription',
    'products'     => 'Products',
  ],
  // Renewal: a short assessment after a prescription expires. Required photo angles (same as a full
  // assessment, so the doctor can compare), then the check-in questions (includes/checkin-data.php) and the
  // quiz Health question. Profile and hair answers are copied from the assessment being renewed.
  'renewal'         => [
    'label'  => 'Renewal',
    'photos' => [
      'top'   => ['label' => 'Top of your head', 'hint' => 'Looking down at your crown, from above.'],
      'front' => ['label' => 'Front hairline', 'hint' => 'Face the camera with your hair pulled back.'],
      'crown' => ['label' => 'Crown', 'hint' => 'The back of the top of your head. Ask someone to help.'],
    ],
  ],
  // Why a round opened, shown as a badge on queue cards and on the review page. new has no badge.
  'round_reasons'   => [
    'new'       => 'New Client',
    'concern'   => 'Concern',
    'renewal'   => 'Renewal',
    'returning' => 'Returning',
  ],
  'consultation'    => [
    'modes'    => ['clinic' => 'Clinic Visit', 'video' => 'Video Call'],
    'whatsapp' => [
      'clinic' => 'Hi RR HairClinic, my doctor asked me to book a clinic visit.',
      'video'  => 'Hi RR HairClinic, my doctor asked me to book a video call.',
    ],
  ],
  'outcomes'        => [
    'ask'          => 'Ask Client',
    'plan'         => 'Record Care Plan',
    'not_suitable' => 'Not Suitable',
  ],
  'photo_views'     => ['Top', 'Front', 'Crown'],
  'answer_groups'   => [
    'profile' => 'Profile',
    'hair'    => 'Hair',
    'health'  => 'Health and Goal',
  ],
  // Answers the doctor should check first: "<question ID>:<option value>" => tooltip text. Shown as a flag icon
  // on that option in Answers. Add or remove entries here; agree clinical flags with the doctors.
  'flags'           => [
    'health:pregnant'    => 'Pregnant, breastfeeding or planning a pregnancy. Check it before deciding.',
    'health:thyroid'     => 'Health condition. Check it before deciding.',
    'health:illness'     => 'Recent illness or surgery. Check it before deciding.',
    'health:stress'      => 'Recent high stress. Check it before deciding.',
    'health:weight-loss' => 'Rapid weight loss or strict dieting. Check it before deciding.',
  ],
  'answer_labels'   => [
    'sex'      => ['short' => 'Sex', 'group' => 'profile'],
    'age'      => ['short' => 'Age', 'group' => 'profile'],
    'changes'  => ['short' => 'Changes', 'group' => 'hair'],
    'duration' => ['short' => 'Onset', 'group' => 'hair'],
    'progress' => ['short' => 'Progress', 'group' => 'hair'],
    'family'   => ['short' => 'Family', 'group' => 'hair'],
    'scalp'    => ['short' => 'Scalp', 'group' => 'hair'],
    'tried'    => ['short' => 'Tried', 'group' => 'hair'],
    'health'   => ['short' => 'Health', 'group' => 'health'],
    'goal'     => ['short' => 'Goal', 'group' => 'health'],
  ],
  // Answers as one paragraph (dashboard/assessment-story): text around each answer, by quiz question ID.
  // Profile answers have no template; they open the paragraph. Used by the assessment and client pages.
  'story_templates' => [
    'changes'  => ['before' => '', 'after' => ', first noticed '],
    'duration' => ['before' => '', 'after' => ' and '],
    'progress' => ['before' => '', 'after' => '. '],
    'family'   => ['before' => 'Family history: ', 'after' => '. '],
    'scalp'    => ['before' => 'Scalp: ', 'after' => '. '],
    'tried'    => ['before' => 'Tried: ', 'after' => '. '],
    'health'   => ['before' => 'Health: ', 'after' => '. '],
    'goal'     => ['before' => 'Goal: ', 'after' => '.'],
  ],
  // Demo only: stands in for the client's answer until /account replies reach the dashboard.
  'demo_reply'      => 'Thanks, doctor. Here is the extra information you asked for.',
  'records'         => [
    // The /account client: one assessment, two rounds. Round 1's prescription is used up by its three orders
    // (OD-09980, OD-10240, OD-10531 in includes/orders-data.php); round 2 is her new quiz. Claim it, ask a
    // question, reply from /account.
    [
      'id'           => 'AS-2950',
      'client_id'   => 'CL-2001',
      'rounds'       => [
        [
          'submitted'    => -90,
          'status'       => 'reviewed',
          'doctor'       => 'safwan',
          'claimed_on'   => -90,
          'decided_on'   => -88,
          'decision'     => 'prescription',
          'message'      => 'Apply 1 ml to a dry scalp twice a day. Shedding in the first weeks is normal.',
          'prescription' => [
            'items'        => [
              ['product_id' => 'PR-006', 'dosage' => '1 ml on a dry scalp, twice a day.', 'supply_days' => 30],
            ],
            'refills'      => 3,
            'valid_months' => 6,
            'used'         => 3,
          ],
          'answers'      => [
            'sex'      => 'female',
            'age'      => '25-34',
            'changes'  => ['part'],
            'duration' => '6-12m',
            'progress' => 'slow',
            'family'   => ['mother'],
            'scalp'    => ['oily'],
            'tried'    => ['shampoo'],
            'health'   => ['none'],
            'goal'     => 'regrow',
          ],
          'photos'       => 3,
        ],
      ],
      'round_reason' => 'returning',
      'submitted'    => 0,
      'status'       => 'new',
      'answers'      => [
        'sex'      => 'female',
        'age'      => '25-34',
        'changes'  => ['part', 'shedding'],
        'duration' => '6-12m',
        'progress' => 'slow',
        'family'   => ['mother'],
        'scalp'    => ['oily', 'itchy'],
        'tried'    => ['shampoo', 'supplements'],
        'health'   => ['stress'],
        'goal'     => 'regrow',
      ],
      'photos'       => 2,
    ],
    [
      'id'        => 'AS-3001',
      'client_id' => 'CL-1001',
      'submitted' => 0,
      'status'    => 'new',
      'answers'   => [
        'sex'      => 'male',
        'age'      => '25-34',
        'changes'  => ['crown', 'shedding'],
        'duration' => '6-12m',
        'progress' => 'slow',
        'family'   => ['father'],
        'scalp'    => ['oily'],
        'tried'    => ['shampoo'],
        'health'   => ['none'],
        'goal'     => 'slow',
      ],
      'photos'     => 3,
    ],
    // Siti Farah: round 1 prescribed Minoxidil 2% (orders OD-10180 and OD-10490); a follow-up on the second order
    // flagged a reaction, and round 2 is her new quiz.
    [
      'id'           => 'AS-3002',
      'client_id'    => 'CL-1004',
      'rounds'       => [
        [
          'submitted'    => -60,
          'status'       => 'reviewed',
          'doctor'       => 'safwan',
          'claimed_on'   => -60,
          'decided_on'   => -58,
          'decision'     => 'prescription',
          'message'      => 'Apply 1 ml to a dry scalp twice a day. Tell us if your scalp gets red or itchy.',
          'prescription' => [
            'items'        => [
              ['product_id' => 'PR-008', 'dosage' => '1 ml on a dry scalp, twice a day.', 'supply_days' => 30],
            ],
            'refills'      => 6,
            'valid_months' => 6,
            'used'         => 2,
          ],
          'answers'      => [
            'sex'      => 'female',
            'age'      => '35-44',
            'changes'  => ['overall'],
            'duration' => '1-3y',
            'progress' => 'slow',
            'family'   => ['mother'],
            'scalp'    => ['dry'],
            'tried'    => ['supplements'],
            'health'   => ['thyroid'],
            'goal'     => 'regrow',
          ],
          'photos'       => 3,
        ],
      ],
      'round_reason' => 'returning',
      'submitted'    => -1,
      'status'       => 'new',
      'answers'      => [
        'sex'      => 'female',
        'age'      => '35-44',
        'changes'  => ['overall', 'part'],
        'duration' => '1-3y',
        'progress' => 'slow',
        'family'   => ['mother'],
        'scalp'    => ['dry'],
        'tried'    => ['supplements'],
        'health'   => ['thyroid'],
        'goal'     => 'regrow',
      ],
      'photos'     => 3,
    ],
    [
      'id'        => 'AS-3003',
      'client_id' => 'CL-1010',
      'submitted' => -2,
      'status'    => 'new',
      'answers'   => [
        'sex'      => 'male',
        'age'      => '45-54',
        'changes'  => ['hairline'],
        'duration' => 'over-3y',
        'progress' => 'stable',
        'family'   => ['father', 'siblings'],
        'scalp'    => ['normal'],
        'tried'    => ['minoxidil'],
        'health'   => ['none'],
        'goal'     => 'explore',
      ],
      'photos'     => 2,
    ],
    [
      'id'         => 'AS-2998',
      'client_id'  => 'CL-1007',
      'submitted'  => -3,
      'status'     => 'in_review',
      'doctor'     => 'rujhan',
      'claimed_on' => -2,
      'asked_on'   => -1,
      'replied'    => true,
      'answers'    => [
        'sex'      => 'male',
        'age'      => '25-34',
        'changes'  => ['shedding'],
        'duration' => 'under-6m',
        'progress' => 'fast',
        'family'   => ['none'],
        'scalp'    => ['itchy', 'flaky'],
        'tried'    => ['none'],
        'health'   => ['illness', 'stress'],
        'goal'     => 'slow',
      ],
      'photos'     => 3,
      'thread'     => [
        [
          'about'      => ['health'],
          'question'   => 'What was the illness or surgery, and when did the shedding start compared with it?',
          'asked_on'   => -1,
          'reply'      => 'I had dengue in August and was in hospital for 5 days. The shedding started about '
            . '2 months later.',
          'replied_on' => 0,
        ],
      ],
      'notes'      => [
        ['text' => 'Possible telogen effluvium. Asked about the illness timeline.', 'on' => -1],
      ],
    ],
    [
      'id'         => 'AS-2999',
      'client_id'  => 'CL-1013',
      'submitted'  => -2,
      'status'     => 'in_review',
      'doctor'     => 'rujhan',
      'claimed_on' => 0,
      'answers'    => [
        'sex'      => 'male',
        'age'      => '18-24',
        'changes'  => ['hairline', 'crown'],
        'duration' => '1-3y',
        'progress' => 'slow',
        'family'   => ['father'],
        'scalp'    => ['oily'],
        'tried'    => ['shampoo', 'supplements'],
        'health'   => ['none'],
        'goal'     => 'regrow',
      ],
      'photos'     => 3,
    ],
    // Held by the client's own doctor (CL-1014: safwan in includes/dashboard-clients-data.php).
    [
      'id'         => 'AS-2995',
      'client_id'  => 'CL-1014',
      'submitted'  => -4,
      'status'     => 'awaiting',
      'doctor'     => 'safwan',
      'claimed_on' => -3,
      'asked_on'   => -1,
      'answers'    => [
        'sex'      => 'female',
        'age'      => '25-34',
        'changes'  => ['patches'],
        'duration' => 'under-6m',
        'progress' => 'fast',
        'family'   => ['none'],
        'scalp'    => ['sensitive'],
        'tried'    => ['none'],
        'health'   => ['pregnant'],
        'goal'     => 'regrow',
      ],
      'photos'     => 2,
      'thread'     => [
        [
          'about'      => ['health'],
          'question'   => 'Are you pregnant, breastfeeding or planning a pregnancy at the moment?',
          'asked_on'   => -3,
          'reply'      => 'I am breastfeeding. My baby is 4 months old.',
          'replied_on' => -2,
        ],
        [
          'about'      => ['changes'],
          'question'   => 'Is the scalp red, sore or scaly where the patches are? A close-up photo of one patch '
            . 'would help.',
          'asked_on'   => -1,
          'reply'      => '',
        ],
      ],
    ],
    // Amir: round 1's prescription ran out (every order used); his renewal in round 2 became Plan v2, a video call
    // before deciding on a new prescription.
    [
      'id'           => 'AS-2992',
      'client_id'   => 'CL-1006',
      'rounds'       => [
        [
          'submitted'    => -100,
          'status'       => 'reviewed',
          'doctor'       => 'safwan',
          'claimed_on'   => -99,
          'decided_on'   => -98,
          'decision'     => 'prescription',
          'message'      => 'Apply the solution to a dry scalp twice a day. We’ll check in after 4 weeks.',
          'prescription' => [
            'items'        => [
              ['product_id' => 'PR-006', 'dosage' => '1 ml on a dry scalp, twice a day.', 'supply_days' => 30],
            ],
            // Used up by OD-09870, OD-10120 and OD-10420 (includes/orders-data.php), so round 2 renews it.
            'refills'      => 3,
            'valid_months' => 12,
            'used'         => 3,
          ],
          'photos'       => 3,
        ],
      ],
      'round_reason' => 'renewal',
      'renewal_of'   => 'RX-2992',
      'checkin'      => [
        'usage'        => 'most',
        'change'       => 'same',
        'shedding'     => 'same',
        'side_effects' => ['none'],
      ],
      'submitted'    => -2,
      'status'       => 'reviewed',
      'doctor'       => 'rujhan',
      'claimed_on'   => -2,
      'decided_on'   => -1,
      'decision'     => 'consultation',
      'message'      => 'Your hair has held steady but hasn’t improved. I’d like to see your scalp on a short video call '
        . 'before we choose the next treatment. Book a time that suits you.',
      'consultation' => ['mode' => 'video', 'status' => 'pending'],
      'answers'      => [
        'sex'      => 'male',
        'age'      => '45-54',
        'changes'  => ['overall', 'patches'],
        'duration' => '1-3y',
        'progress' => 'slow',
        'family'   => ['father'],
        'scalp'    => ['normal'],
        'tried'    => ['supplements'],
        'health'   => ['thyroid'],
        'goal'     => 'regrow',
      ],
      'photos'       => 3,
    ],
    // Daniel: Finasteride on a prescription (order OD-10477); his follow-up has had no reply.
    [
      'id'           => 'AS-2946',
      'client_id'    => 'CL-1003',
      'submitted'    => -38,
      'status'       => 'reviewed',
      'doctor'       => 'safwan',
      'claimed_on'   => -38,
      'decided_on'   => -36,
      'decision'     => 'prescription',
      'message'      => 'Take one tablet a day. Results take 3 to 6 months, so keep going even if you see no change.',
      'prescription' => [
        'items'        => [
          ['product_id' => 'PR-007', 'dosage' => 'One tablet a day, with or without food.', 'supply_days' => 30],
        ],
        'refills'      => 6,
        'valid_months' => 12,
        'used'         => 1,
      ],
      'answers'      => [
        'sex'      => 'male',
        'age'      => '35-44',
        'changes'  => ['crown', 'hairline'],
        'duration' => '1-3y',
        'progress' => 'slow',
        'family'   => ['father'],
        'scalp'    => ['normal'],
        'tried'    => ['shampoo'],
        'health'   => ['none'],
        'goal'     => 'slow',
      ],
      'photos'       => 3,
    ],
    [
      'id'           => 'AS-2990',
      'client_id'    => 'CL-1005',
      'submitted'    => -32,
      'status'       => 'reviewed',
      'doctor'       => 'rujhan',
      'claimed_on'   => -32,
      'decided_on'   => -30,
      'decision'     => 'prescription',
      'message'      => 'Apply the solution to a dry scalp twice a day. We’ll check in after 4 weeks.',
      'prescription' => [
        'items'        => [
          ['product_id' => 'PR-006', 'dosage' => '1 ml on a dry scalp, twice a day.', 'supply_days' => 30],
        ],
        'refills'      => 5,
        'valid_months' => 6,
        // Orders placed so far; the first order is FU-2960's chain in includes/follow-ups-data.php.
        'used'         => 1,
      ],
      'answers'      => [
        'sex'      => 'male',
        'age'      => '35-44',
        'changes'  => ['crown'],
        'duration' => '1-3y',
        'progress' => 'slow',
        'family'   => ['father'],
        'scalp'    => ['normal'],
        'tried'    => ['shampoo'],
        'health'   => ['none'],
        'goal'     => 'regrow',
      ],
      'photos'       => 3,
    ],
    [
      'id'         => 'AS-2987',
      'client_id'  => 'CL-1002',
      'submitted'  => -3,
      'status'     => 'not_suitable',
      'doctor'     => 'safwan',
      'claimed_on' => -3,
      'decided_on' => -2,
      'message'    => 'Your hair changes need a scalp examination in person. Please book a clinic visit so we can '
        . 'check the cause.',
      'answers'    => [
        'sex'      => 'female',
        'age'      => '18-24',
        'changes'  => ['patches', 'breakage'],
        'duration' => 'under-6m',
        'progress' => 'fast',
        'family'   => ['none'],
        'scalp'    => ['itchy', 'flaky'],
        'tried'    => ['none'],
        'health'   => ['weight-loss'],
        'goal'     => 'explore',
      ],
      'photos'     => 3,
    ],
    // Michelle: Plan v1 recommended care products; she now reports an itchy, red scalp, so her assessment is back
    // in Open as a Concern.
    [
      'id'           => 'AS-2984',
      'client_id'   => 'CL-1011',
      'rounds'       => [
        [
          'submitted'  => -42,
          'status'     => 'reviewed',
          'doctor'     => 'safwan',
          'claimed_on' => -41,
          'decided_on' => -40,
          'decision'   => 'basic',
          'message'    => 'Your scalp looks healthy. Use the shampoo and mask 3 times a week to reduce breakage.',
          'products'   => ['PR-002', 'PR-010'],
          'photos'     => 2,
        ],
      ],
      'round_reason' => 'concern',
      'submitted'    => 0,
      'status'       => 'new',
      'checkin'      => [
        'usage'        => 'directed',
        'change'       => 'worse',
        'shedding'     => 'more',
        'side_effects' => ['itch', 'redness'],
      ],
      'client_note' => 'My scalp has been itchy and red for about a week. It started after I began using the mask '
        . 'every day instead of 3 times a week.',
      'answers'      => [
        'sex'      => 'female',
        'age'      => '25-34',
        'changes'  => ['breakage'],
        'duration' => '6-12m',
        'progress' => 'stable',
        'family'   => ['none'],
        'scalp'    => ['dry'],
        'tried'    => ['none'],
        'health'   => ['none'],
        'goal'     => 'scalp',
      ],
      'photos'       => 2,
    ],
  ],
];
