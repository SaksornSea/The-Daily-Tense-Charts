/**
 * Simple tense Logic for English verbs
 */

const tenseLogic = {
  // Basic regular verb conjugation
  conjugate(verb) {
    verb = verb.toLowerCase().trim();
    let v1 = verb;
    let v2, v3, ving, v3s;

    // Simple rule-based irregulars for demonstration
    const irregulars = {
      be: { v2: "was/were", v3: "been" },
      beat: { v2: "beat", v3: "beaten" },
      become: { v2: "became", v3: "become" },
      begin: { v2: "began", v3: "begun" },
      bend: { v2: "bent", v3: "bent" },
      bet: { v2: "bet", v3: "bet" },
      bite: { v2: "bit", v3: "bitter" },
      blow: { v2: "blew", v3: "blown" },
      break: { v2: "broke", v3: "broken" },
      bring: { v2: "brought", v3: "brought" },
      broadcast: { v2: "broadcast", v3: "broadcast" },
      build: { v2: "built", v3: "built" },
      burst: { v2: "burst", v3: "burst" },
      buy: { v2: "bought", v3: "bought" },
      catch: { v2: "caught", v3: "caught" },
      choose: { v2: "chose", v3: "chosen" },
      come: { v2: "came", v3: "come" },
      cost: { v2: "cost", v3: "cost" },
      creep: { v2: "crept", v3: "crept" },
      cut: { v2: "cut", v3: "cut" },
      deal: { v2: "dealt", v3: "dealt" },
      dig: { v2: "dug", v3: "dug" },
      do: { v2: "did", v3: "done" },
      draw: { v2: "drew", v3: "drawn" },
      drink: { v2: "drank", v3: "drunk" },
      drive: { v2: "drove", v3: "driven" },
      eat: { v2: "ate", v3: "eaten" },
      fall: { v2: "fell", v3: "fallen" },
      feed: { v2: "fed", v3: "fed" },
      feel: { v2: "felt", v3: "felt" },
      fight: { v2: "fought", v3: "fought" },
      find: { v2: "found", v3: "found" },
      flee: { v2: "fled", v3: "fled" },
      fly: { v2: "flew", v3: "flown" },
      forbid: { v2: "forbade", v3: "forbidden" },
      forget: { v2: "forgot", v3: "forgotten" },
      forgive: { v2: "forgave", v3: "forgiven" },
      freeze: { v2: "froze", v3: "frozen" },
      get: { v2: "got", v3: "gotten" },
      give: { v2: "gave", v3: "given" },
      go: { v2: "went", v3: "gone" },
      grow: { v2: "grew", v3: "grown" },
      hang: { v2: "hung", v3: "hung" },
      have: { v2: "had", v3: "had" },
      hear: { v2: "heard", v3: "heard" },
      hide: { v2: "hid", v3: "hidden" },
      hit: { v2: "hit", v3: "hit" },
      hold: { v2: "held", v3: "held" },
      hurt: { v2: "hurt", v3: "hurt" },
      keep: { v2: "kept", v3: "kept" },
      kneel: { v2: "knelt", v3: "knelt" },
      know: { v2: "knew", v3: "known" },
      lay: { v2: "laid", v3: "laid" },
      lead: { v2: "led", v3: "led" },
      leave: { v2: "left", v3: "left" },
      lend: { v2: "lent", v3: "lent" },
      let: { v2: "let", v3: "let" },
      lie: { v2: "lay", v3: "lain" },
      light: { v2: "lit", v3: "lit" },
      lose: { v2: "lost", v3: "lost" },
      make: { v2: "made", v3: "made" },
      mean: { v2: "meant", v3: "meant" },
      meet: { v2: "met", v3: "met" },
      pay: { v2: "paid", v3: "paid" },
      put: { v2: "put", v3: "put" },
      read: { v2: "read", v3: "read" },
      ride: { v2: "rode", v3: "ridden" },
      ring: { v2: "rang", v3: "rung" },
      rise: { v2: "rose", v3: "risen" },
      run: { v2: "ran", v3: "run" },
      say: { v2: "said", v3: "said" },
      see: { v2: "saw", v3: "seen" },
      seek: { v2: "sought", v3: "sought" },
      sell: { v2: "sold", v3: "sold" },
      send: { v2: "sent", v3: "sent" },
      set: { v2: "set", v3: "set" },
      sew: { v2: "sewed", v3: "sewn" },
      shake: { v2: "shook", v3: "shaken" },
      shine: { v2: "shone", v3: "shone" },
      shoot: { v2: "shot", v3: "shot" },
      show: { v2: "showed", v3: "shown" },
      shrink: { v2: "shrank", v3: "shrunk" },
      shut: { v2: "shut", v3: "shut" },
      sing: { v2: "sang", v3: "sung" },
      sink: { v2: "sank", v3: "sunk" },
      sit: { v2: "sat", v3: "sat" },
      sleep: { v2: "slept", v3: "slept" },
      slide: { v2: "slid", v3: "slid" },
      speak: { v2: "spoke", v3: "spoken" },
      spend: { v2: "spent", v3: "spent" },
      spit: { v2: "spat", v3: "spat" },
      split: { v2: "split", v3: "split" },
      spread: { v2: "spread", v3: "spread" },
      spring: { v2: "sprang", v3: "sprung" },
      stand: { v2: "stood", v3: "stood" },
      steal: { v2: "stole", v3: "stolen" },
      stick: { v2: "stuck", v3: "stuck" },
      sting: { v2: "stung", v3: "stung" },
      stink: { v2: "stank", v3: "stunk" },
      strike: { v2: "struck", v3: "struck" },
      swear: { v2: "swore", v3: "sworn" },
      sweep: { v2: "swept", v3: "swept" },
      swim: { v2: "swam", v3: "swum" },
      swing: { v2: "swung", v3: "swung" },
      take: { v2: "took", v3: "taken" },
      teach: { v2: "taught", v3: "taught" },
      tear: { v2: "tore", v3: "torn" },
      tell: { v2: "told", v3: "told" },
      think: { v2: "thought", v3: "thought" },
      throw: { v2: "threw", v3: "thrown" },
      understand: { v2: "understood", v3: "understood" },
      wake: { v2: "woke", v3: "woken" },
      wear: { v2: "wore", v3: "worn" },
      weep: { v2: "wept", v3: "wept" },
      win: { v2: "won", v3: "won" },
      write: { v2: "wrote", v3: "written" },
    };

    if (irregulars[verb]) {
      v2 = irregulars[verb].v2;
      v3 = irregulars[verb].v3;
    } else {
      // Very basic regular rules
      if (verb.endsWith("e")) {
        v2 = v3 = verb + "d";
      } else if (verb.endsWith("y") && !/[aeiou]y$/.test(verb)) {
        v2 = v3 = verb.slice(0, -1) + "ied";
      } else {
        v2 = v3 = verb + "ed";
      }
    }

    // Ving (continuous)
    if (verb.endsWith("e") && !verb.endsWith("ee")) {
      ving = verb.slice(0, -1) + "ing";
    } else {
      ving = verb + "ing";
    }

    // Third person singular (Present Simple)
    if (
      verb.endsWith("ch") ||
      verb.endsWith("sh") ||
      verb.endsWith("x") ||
      verb.endsWith("s") ||
      verb.endsWith("o")
    ) {
      v3s = verb + "es";
    } else if (verb.endsWith("y") && !/[aeiou]y$/.test(verb)) {
      v3s = verb.slice(0, -1) + "ies";
    } else {
      v3s = verb + "s";
    }

    return { v1, v2, v3, ving, v3s };
  },

  getAuxiliary(subject, tense) {
    subject = subject.toLowerCase().trim();
    const isPlural = ["they", "we", "you"].includes(subject);
    const isI = subject === "i";
    const isThirdSingular = !isI && !isPlural && subject !== "plural"; // simplified

    switch (tense) {
      case "be_present":
        if (isI) return "am";
        if (isPlural) return "are";
        return "is";
      case "be_past":
        if (isI || isThirdSingular) return "was";
        return "were";
      case "have_present":
        if (isThirdSingular) return "has";
        return "have";
      case "do_present":
        if (isThirdSingular) return "does";
        return "do";
      default:
        return "";
    }
  },

  generateChart(subject, verb) {
    const conj = this.conjugate(verb);
    const s = subject;

    const active = {
      past: {
        simple: `${s} ${conj.v2}`,
        perfect: `${s} had ${conj.v3}`,
        continuous: `${s} ${this.getAuxiliary(s, "be_past")} ${conj.ving}`,
        perfect_continuous: `${s} had been ${conj.ving}`,
      },
      present: {
        simple: `${s} ${this.getAuxiliary(s, "do_present") === "does" ? conj.v3s : conj.v1}`,
        perfect: `${s} ${this.getAuxiliary(s, "have_present")} ${conj.v3}`,
        continuous: `${s} ${this.getAuxiliary(s, "be_present")} ${conj.ving}`,
        perfect_continuous: `${s} ${this.getAuxiliary(s, "have_present")} been ${conj.ving}`,
      },
      future: {
        simple: `${s} will ${conj.v1}`,
        perfect: `${s} will have ${conj.v3}`,
        continuous: `${s} will be ${conj.ving}`,
        perfect_continuous: `${s} will have been ${conj.ving}`,
      },
    };

    const passive = {
      past: {
        simple: `${s} ${this.getAuxiliary(s, "be_past")} ${conj.v3}`,
        perfect: `${s} had been ${conj.v3}`,
        continuous: `${s} ${this.getAuxiliary(s, "be_past")} being ${conj.v3}`,
        perfect_continuous: `${s} had been being ${conj.v3}`,
      },
      present: {
        simple: `${s} ${this.getAuxiliary(s, "be_present")} ${conj.v3}`,
        perfect: `${s} ${this.getAuxiliary(s, "have_present")} been ${conj.v3}`,
        continuous: `${s} ${this.getAuxiliary(s, "be_present")} being ${conj.v3}`,
        perfect_continuous: `${s} ${this.getAuxiliary(s, "have_present")} been being ${conj.v3}`,
      },
      future: {
        simple: `${s} will be ${conj.v3}`,
        perfect: `${s} will have been ${conj.v3}`,
        continuous: `${s} will be being ${conj.v3}`,
        perfect_continuous: `${s} will have been being ${conj.v3}`,
      },
    };

    return { active, passive };
  },
};

if (typeof module !== "undefined") {
  module.exports = tenseLogic;
}
